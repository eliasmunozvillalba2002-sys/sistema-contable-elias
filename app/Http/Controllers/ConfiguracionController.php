<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PlanCuenta;
use App\Models\ConfiguracionTarifa;
use App\Models\Institucion;
use Illuminate\Support\Facades\Storage;
// --- IMPORTAR TODOS LOS NUEVOS MODELOS ---
use App\Models\ProgramaAcademico;
use App\Models\Grado;
use App\Models\Grupo;
use App\Models\PlanDePago;
use App\Models\DetallePlanDePago;
use Illuminate\Support\Facades\DB;

class ConfiguracionController extends Controller
{
    /**
     * Muestra el menú principal de Configuración.
     */
    public function index()
    {
        $institucion = Institucion::first();
        return view('configuracion.index', compact('institucion'));
    }

    // -----------------------------------------------------------------
    // MÉTODOS PARA PROGRAMAS ACADÉMICOS
    // -----------------------------------------------------------------

    public function indexProgramas()
    {
        $programas = ProgramaAcademico::all();
        return view('configuracion.programas.index', compact('programas'));
    }

    public function createPrograma()
    {
        return view('configuracion.programas.create');
    }

    public function editPrograma($id)
    {
        $programa = ProgramaAcademico::findOrFail($id);
        return view('configuracion.programas.edit', compact('programa'));
    }

    public function updatePrograma(Request $request, $id)
    {
        $programa = ProgramaAcademico::findOrFail($id);
        $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo' => 'required|in:Colegio,Tecnico',
        ]);
        $programa->update($request->only(['nombre','tipo']));
        return redirect()->route('programas.index')->with('success', 'Programa actualizado.');
    }

    public function destroyPrograma($id)
    {
        $programa = ProgramaAcademico::findOrFail($id);
        // Evitar eliminar si tiene grados asociados
        if ($programa->grados()->count() > 0) {
            return redirect()->route('programas.index')->with('error', 'No se puede eliminar el programa: tiene grados asociados.');
        }
        $programa->delete();
        return redirect()->route('programas.index')->with('success','Programa eliminado.');
    }

    public function storePrograma(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo' => 'required|in:Colegio,Tecnico',
        ]);
        ProgramaAcademico::create($request->only(['nombre','tipo']));
        return redirect()->route('programas.index')->with('success', 'Programa Académico creado.');
    }

    // -----------------------------------------------------------------
    // MÉTODOS PARA GRADOS / NIVELES
    // -----------------------------------------------------------------

    public function indexGrados()
    {
        $grados = Grado::with('programa')->get();
        return view('configuracion.grados.index', compact('grados'));
    }

    public function createGrado()
    {
        $programas = ProgramaAcademico::all();
        return view('configuracion.grados.create', compact('programas'));
    }

    public function storeGrado(Request $request)
    {
        $request->validate([
            'programa_id' => 'required|exists:programas_academicos,id',
            'nombre' => 'required|string|max:255',
            'duracion_tipo' => 'required|in:Anual,Semestral',
        ]);
        Grado::create($request->only(['programa_id','nombre','duracion_tipo']));
        return redirect()->route('grados.index')->with('success', 'Grado/Nivel creado.');
    }

    public function editGrado($id)
    {
        $programas = ProgramaAcademico::all();
        $grado = Grado::findOrFail($id);
        return view('configuracion.grados.edit', compact('grado','programas'));
    }

    public function updateGrado(Request $request, $id)
    {
        $grado = Grado::findOrFail($id);
        $request->validate([
            'programa_id' => 'required|exists:programas_academicos,id',
            'nombre' => 'required|string|max:255',
            'duracion_tipo' => 'required|in:Anual,Semestral',
        ]);
        $grado->update($request->only(['programa_id','nombre','duracion_tipo']));
        return redirect()->route('grados.index')->with('success','Grado actualizado.');
    }

    public function destroyGrado($id)
    {
        $grado = Grado::findOrFail($id);
        // Evitar eliminar si tiene grupos o tarifas asociadas
        if ($grado->grupos()->count() > 0 || $grado->tarifas()->count() > 0) {
            return redirect()->route('grados.index')->with('error', 'No se puede eliminar el grado: tiene grupos o tarifas asociados.');
        }
        $grado->delete();
        return redirect()->route('grados.index')->with('success','Grado eliminado.');
    }

    // -----------------------------------------------------------------
    // MÉTODOS PARA PLANES DE PAGO (PLANTILLAS)
    // -----------------------------------------------------------------

    public function indexPlanesDePago()
    {
        $planes = PlanDePago::withCount('detalles')->get();
        return view('configuracion.planes.index', compact('planes'));
    }

    public function createPlanDePagos()
    {
        return view('configuracion.planes.create');
    }

    public function storePlanDePagos(Request $request)
    {
        $request->validate([
            'nombre_plantilla' => 'required|string|max:255|unique:planes_de_pago,nombre_plantilla',
        ]);
        $plan = PlanDePago::create($request->only(['nombre_plantilla']));
        // Redirige al detalle para añadir cuotas
        return redirect()->route('planes.showDetalles', $plan->id)->with('success', 'Plantilla creada. Ahora añada las cuotas.');
    }

    // Para ver y agregar cuotas (detalles) a una plantilla
    public function showPlanDePagosDetalles($id)
    {
        $plan = PlanDePago::with('detalles')->findOrFail($id);
        return view('configuracion.planes.showDetalles', compact('plan'));
    }

    // Para guardar una nueva cuota (detalle)
    public function storePlanDePagosDetalle(Request $request)
    {
        $request->validate([
            'plan_de_pagos_id' => 'required|exists:planes_de_pago,id',
            'nombre_cuota' => 'required|string|max:255',
            'porcentaje_del_total' => 'required|numeric|min:0.01|max:100',
            'mes_vencimiento' => 'required|integer|min:1|max:12',
            'dia_vencimiento' => 'required|integer|min:1|max:31',
        ]);

        // Validación para que no sume más de 100%
        $plan = PlanDePago::find($request->plan_de_pagos_id);
        $totalActual = $plan->detalles()->sum('porcentaje_del_total');
        
        if (($totalActual + $request->porcentaje_del_total) > 100.01) { // Pequeño margen
             return back()->with('error', 'Error: El porcentaje total de la plantilla no puede superar el 100%.');
        }

        DetallePlanDePago::create($request->only([
            'plan_de_pagos_id','nombre_cuota','porcentaje_del_total','mes_vencimiento','dia_vencimiento'
        ]));
        return redirect()->route('planes.showDetalles', $request->plan_de_pagos_id)->with('success', 'Cuota añadida.');
    }


    // -----------------------------------------------------------------
    // MÉTODOS PARA TARIFAS (CON LA NUEVA LÓGICA)
    // -----------------------------------------------------------------

    public function indexTarifa()
    {
        $tarifas = ConfiguracionTarifa::with(['grado.programa', 'planDePago', 'cuentaIngreso'])->get();
        return view('configuracion.tarifas.index', compact('tarifas'));
    }

    public function createTarifa()
    {
        // 1. Cargar Cuentas Contables (Solo de Ingreso y Auxiliares)
        $cuentasIngreso = PlanCuenta::where('tipo_cuenta', 'Ingreso')
                                    ->where('es_auxiliar', true)
                                    ->orderBy('codigo')
                                    ->get();
        
        // 2. Cargar Planes de Pago (Plantillas de cuotas)
        // OJO: Usamos el modelo PlanDePago (Singular)
        $planesDePago = PlanDePago::all(); 

        // 3. Cargar Grados Académicos (Para asociar la tarifa)
        $grados = Grado::with('programa')->get();

        // 4. Enviar todo a la vista
        return view('configuracion.tarifas.create', compact('cuentasIngreso', 'planesDePago', 'grados'));
    }

    public function storeTarifa(Request $request)
    {
        // 1. Validación robusta
        $request->validate([
            'grado_id' => 'required|exists:grados,id',
            'nombre_concepto' => 'required|string|max:255',
            'monto_total_bruto' => 'required|numeric|min:0',
            'plan_de_pagos_id' => 'required|exists:planes_de_pago,id', // Tabla plural
            'cuenta_ingreso_id' => 'required|exists:plan_cuentas,id',
        ]);

        // 2. Guardar en Base de Datos
        ConfiguracionTarifa::create([
            'grado_id' => $request->grado_id,
            'nombre_concepto' => $request->nombre_concepto,
            'monto_total_bruto' => $request->monto_total_bruto,
            'plan_de_pagos_id' => $request->plan_de_pagos_id,
            'cuenta_ingreso_id' => $request->cuenta_ingreso_id,
        ]);

        return redirect()->route('tarifas.index')->with('success', 'Tarifa creada exitosamente.');
    }
    // -----------------------------------------------------------------
    // MÉTODOS PARA GRUPOS / AULAS
    // -----------------------------------------------------------------

    public function createGrupo()
    {
        // Cargamos los grados para el select
        $grados = Grado::with('programa')->orderBy('nombre')->get();
        return view('configuracion.grupos.create', compact('grados'));
    }

    public function storeGrupo(Request $request)
    {
        $request->validate([
            'grado_id' => 'required|exists:grados,id',
            'nombre' => 'required|string|max:255',
            'anio_lectivo' => 'required|string|max:10',
        ]);

        Grupo::create($request->only(['grado_id','nombre','anio_lectivo']));

        return redirect()->route('configuracion.index')->with('success', 'Grupo creado correctamente.');
    }
    public function indexGrupos()
    {
        // Traemos los grupos con su Grado y el Programa de ese Grado (Eager Loading)
        $grupos = Grupo::with('grado.programa')
                       ->orderBy('anio_lectivo', 'desc')
                       ->orderBy('nombre', 'asc')
                       ->get();
                       
        return view('configuracion.grupos.index', compact('grupos'));
    }

    public function editGrupo($id)
    {
        $grados = Grado::with('programa')->orderBy('nombre')->get();
        $grupo = Grupo::findOrFail($id);
        return view('configuracion.grupos.edit', compact('grupo','grados'));
    }

    public function updateGrupo(Request $request, $id)
    {
        $grupo = Grupo::findOrFail($id);
        $request->validate([
            'grado_id' => 'required|exists:grados,id',
            'nombre' => 'required|string|max:255',
            'anio_lectivo' => 'required|string|max:10',
        ]);
        $grupo->update($request->only(['grado_id','nombre','anio_lectivo']));
        return redirect()->route('grupos.index')->with('success','Grupo actualizado.');
    }

    public function destroyGrupo($id)
    {
        $grupo = Grupo::findOrFail($id);
        // Evitar eliminar si hay registros de matrículas enlazados (si aplica)
        $existeMatricula = \App\Models\Matricula::where('grupo_id', $grupo->id)->exists();
        if ($existeMatricula) {
            return redirect()->route('grupos.index')->with('error','No se puede eliminar el grupo: tiene matrículas asociadas.');
        }
        $grupo->delete();
        return redirect()->route('grupos.index')->with('success','Grupo eliminado.');
    }

    // -----------------------------------------------------------------
    // MÉTODOS PARA CONFIGURACIÓN DE LA INSTITUCIÓN (DATOS INSTITUCIONALES)
    // -----------------------------------------------------------------

    /**
     * Mostrar formulario para editar los datos institucionales.
     */
    public function editInstitucion()
    {
        $institucion = Institucion::first();
        if (! $institucion) {
            $institucion = Institucion::create([]);
        }
        return view('configuracion.institucion', compact('institucion'));
    }

    /**
     * Actualizar los datos institucionales.
     */
    public function updateInstitucion(Request $request)
    {
        $institucion = Institucion::first();
        if (! $institucion) {
            $institucion = new Institucion();
        }

        $request->validate([
            'nombre_institucion' => 'required|string|max:255',
            'nit' => 'nullable|string|max:50',
            'direccion' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:150',
            'resolucion_aprobacion' => 'nullable|string|max:255',
            'pie_pagina_recibos' => 'nullable|string',
            'logo' => 'nullable|image|max:2048',
        ]);

        $data = $request->only([
            'nombre_institucion','nit','direccion','telefono','email','resolucion_aprobacion','pie_pagina_recibos'
        ]);

        // Manejar carga de logo si existe
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('logos', 'public');
            $data['logo_path'] = $path;
        }

        $institucion->fill($data);
        $institucion->save();

        return redirect()->route('configuracion.index')->with('success', 'Datos institucionales actualizados.');
    }
}