<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Estudiante;
use App\Models\Matricula;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

// --- NUEVOS MODELOS IMPORTADOS ---
use App\Models\ConfiguracionTarifa;
use App\Models\ProgramaAcademico;
use App\Models\Grado;
use App\Models\Grupo;
use App\Models\Deuda;
use App\Models\PlanDePagos;

// --- IMPORTAR EL NUEVO TRAIT ---
use App\Traits\GeneradorDeudaTrait;

class EstudianteControlador extends Controller
{
    // --- USAR EL NUEVO TRAIT ---
    use GeneradorDeudaTrait;

    public function abrirInterfaxEstudiante()
    {
        return view('estudiantes.consultaestudiantes');
    }
    
    /**
     * MÉTODO ACTUALIZADO:
     * Ahora carga los Programas Académicos para el primer <select>
     */
   

    public function abrirInterfaxNuevoEstudiante()
    {
        // 1. Cargamos las Tarifas (para el cobro)
        $tarifas = ConfiguracionTarifa::with('cuentaIngreso')->get();

        // 2. Cargamos los Programas (para el select académico) ¡ESTO FALTABA!
        $programas = ProgramaAcademico::all();
        
        // 3. Enviamos ambas variables a la vista
        return view('estudiantes.registrar_estudiantes', compact('tarifas', 'programas'));
    }

    /**
     * MÉTODO ACTUALIZADO:
     * El listado ahora debe unirse a Grados y Programas.
     */
    public function abrirInterfaxListaEstudiante(Request $request)
    {
        // 1. Construimos la consulta BASE con los Joins
        $query = Estudiante::select(
            'estudiantes.*', 
            'm.estado',
            'g.nombre as grado_nombre',
            'p.nombre as programa_nombre',
            'gr.nombre as grupo_nombre'
        )
        ->leftJoin('matriculas as m', function ($join) {
            $join->on('m.estudiante_id', '=', 'estudiantes.id')
                 ->whereRaw('m.id = (SELECT MAX(id) FROM matriculas WHERE matriculas.estudiante_id = estudiantes.id)');
        })
        ->leftJoin('grados as g', 'm.grado_id', '=', 'g.id')
        ->leftJoin('grupos as gr', 'm.grupo_id', '=', 'gr.id')
        ->leftJoin('programas_academicos as p', 'g.programa_id', '=', 'p.id');

        // 2. APLICAMOS LOS FILTROS (Si el usuario seleccionó algo)

        // Filtro por Texto (Nombre o Documento)
        if ($request->filled('buscar')) {
            $b = $request->buscar;
            $query->where(function ($q) use ($b) {
                $q->where('estudiantes.nombres', 'like', "%$b%")
                  ->orWhere('estudiantes.apellidos', 'like', "%$b%")
                  ->orWhere('estudiantes.numero_documento', 'like', "%$b%");
            });
        }

        // Filtro por Estado
        if ($request->filled('estado') && $request->estado != 'todos') {
             $query->where('m.estado', $request->estado);
        }

        // Filtro por Programa
        if ($request->filled('programa_id')) {
            $query->where('p.id', $request->programa_id);
        }

        // Filtro por Grado / Nivel
        if ($request->filled('grado_id')) {
            $query->where('g.id', $request->grado_id);
        }

        // Filtro por Grupo
        if ($request->filled('grupo_id')) {
            $query->where('gr.id', $request->grupo_id);
        }

        // 3. Ordenar y Paginar
        $estudiantes = $query->orderBy('estudiantes.apellidos')->paginate(10);
        
        // Mantenemos los filtros en la paginación (para que no se pierdan al cambiar de página)
        $estudiantes->appends($request->all());

        // 4. Cargar listas para los Selects del formulario de filtro
        $programas = \App\Models\ProgramaAcademico::all();
        $grados = \App\Models\Grado::all();
        $grupos = \App\Models\Grupo::all(); // Traemos todos por simplicidad en el filtro

        return view('estudiantes.listadoestudiantes', compact('estudiantes', 'programas', 'grados', 'grupos'));
    }

    /**
     * MÉTODO STORE 100% REESCRITO (El más importante)
     */
    public function store(Request $request)
    {
        // 1. Validaciones (Agrega tarifa_id y más campos)
        $request->validate([
            'numero_documento' => ['required','string','max:50'],
            'nombres' => 'required|string|max:150',
            'apellidos' => 'required|string|max:150',
            'tipo_documento' => 'nullable|string|max:10',
            'lugar_expedicion' => 'nullable|string|max:150',
            'fecha_expedicion' => 'nullable|date',
            'pais_origen' => 'nullable|string|max:100',
            'lugar_nacimiento' => 'nullable|string|max:150',
            'fecha_nacimiento' => 'nullable|date',
            'genero' => 'nullable|string|max:50',
            'tipo_sangre' => 'nullable|string|max:10',
            'direccion' => 'nullable|string|max:255',
            'municipio_residencia' => 'nullable|string|max:150',
            'telefono' => 'nullable|string|max:50',
            'correo' => 'nullable|email|max:150',
            'estrato' => 'nullable|integer|min:0|max:10',
            'fecha_matricula' => 'nullable|date',
            'anio_lectivo' => 'required',
            'tarifa_id' => 'required|exists:configuracion_tarifas,id', // OBLIGATORIO
            'grado_id' => 'required|exists:grados,id',
            'grupo_id' => 'required|exists:grupos,id',
            'descuento_fijo_porcentaje' => 'nullable|numeric|min:0|max:100'
        ]);

        DB::beginTransaction();
        try {
            // 2. Crear/Actualizar Estudiante (Igual que tenías)
            $estudiante = Estudiante::updateOrCreate(
                ['numero_documento' => $request->numero_documento],
                [
                    'nombres' => $request->nombres,
                    'apellidos' => $request->apellidos,
                    'tipo_documento' => $request->tipo_documento,
                    'lugar_expedicion' => $request->lugar_expedicion,
                    'fecha_expedicion' => $request->fecha_expedicion,
                    'pais_origen' => $request->pais_origen,
                    'lugar_nacimiento' => $request->lugar_nacimiento,
                    'fecha_nacimiento' => $request->fecha_nacimiento,
                    'genero' => $request->genero,
                    'tipo_sangre' => $request->tipo_sangre,
                    'direccion' => $request->direccion,
                    'municipio_residencia' => $request->municipio_residencia,
                    'telefono' => $request->telefono,
                    // El formulario usa el name 'correo' pero la columna/model usa 'correo_electronico'
                    'correo_electronico' => $request->correo,
                    'estrato' => $request->estrato,
                ]
            );

            // 3. Crear Matrícula CON TARIFA
            $matricula = Matricula::create([
    'estudiante_id' => $estudiante->id,
    'fecha_matricula' => $request->fecha_matricula ?? now()->toDateString(),
    'anio_lectivo' => $request->anio_lectivo,
    
    // --- CORRECCIÓN CRÍTICA AQUÍ ---
    // En el formulario el 'name' es 'grado_id', no 'ciclo'.
    // En la base de datos la columna es 'grado_id'.
    'grado_id' => $request->grado_id, 
    'grupo_id' => $request->grupo_id, 
    
    // (Opcional) Si tu base de datos aún tiene las columnas de texto antiguas 'ciclo' y 'grupo',
    // puedes llenarlas con los mismos IDs o dejarlas null si lo permites.
    // 'ciclo' => $request->grado_id, 
    // 'grupo' => $request->grupo_id,
    
    'estado' => 'Matriculado',
    
    // Guardamos la tarifa y el descuento (Contabilidad)
    'tarifa_id' => $request->tarifa_id, 
    'descuento_fijo_porcentaje' => $request->descuento_fijo_porcentaje ?? 0,
]);

// 4. ¡GENERAR DEUDA AUTOMÁTICA!
$this->generarDeudasPagar($matricula);

DB::commit();
return redirect()->back()->with('success', 'Estudiante matriculado y plan de pagos generado exitosamente.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    // =================================================================
    // --- NUEVAS RUTAS AJAX PARA SELECTS DINÁMICOS ---
    // =================================================================

    /**
     * API: Obtiene los Grados de un Programa
     */
    public function getGradosPorPrograma(Request $request)
    {
        $request->validate(['programa_id' => 'required|exists:programas_academicos,id']);
        
        $grados = Grado::where('programa_id', $request->programa_id)
                       ->orderBy('nombre')
                       ->get(['id', 'nombre']);
                       
        return response()->json($grados);
    }

    /**
     * API: Obtiene los Grupos de un Grado para un año lectivo
     */
    public function getGruposPorGrado(Request $request)
    {
        $request->validate([
            'grado_id' => 'required|exists:grados,id',
            'anio_lectivo' => 'required|string|max:10'
        ]);
        
        $grupos = Grupo::where('grado_id', $request->grado_id)
                       ->where('anio_lectivo', $request->anio_lectivo)
                       ->orderBy('nombre')
                       ->get(['id', 'nombre']);
                       
        return response()->json($grupos);
    }


    // =================================================================
    // --- TUS MÉTODOS ANTERIORES (Se mantienen igual) ---
    // =================================================================

    public function buscar(Request $request)
    {
        $request->validate(['numero_documento' => 'required|string']);
        $estudiante = Estudiante::where('numero_documento', $request->numero_documento)->first();

        if ($estudiante) {
            return response()->json(['found' => true, 'data' => $estudiante]);
        }
        return response()->json(['found' => false]);
    }
    
    // (Tu método editarDatos está bien)
    public function editarDatos($id)
    {
        $estudiante = Estudiante::findOrFail($id);
        return view('estudiantes.Actualizar_datos', compact('estudiante'));
    }

    // (Tu método actualizarDatos está bien)
    public function actualizarDatos(Request $request, $id)
    {
        $estudiante = Estudiante::findOrFail($id);
        // (Tu lógica de validación y $dataEstudiante)
        $dataEstudiante = [
            'nombres' => $request->nombres, 'apellidos' => $request->apellidos,
            'tipo_documento' => $request->tipo_documento, 'numero_documento' => $request->numero_documento,
            'lugar_expedicion' => $request->lugar_expedicion, 'fecha_expedicion' => $request->fecha_expedicion,
            'pais_origen' => $request->pais_origen, 'lugar_nacimiento' => $request->lugar_nacimiento,
            'fecha_nacimiento' => $request->fecha_nacimiento, 'genero' => $request->genero,
            'tipo_sangre' => $request->tipo_sangre, 'direccion' => $request->direccion,
            'municipio_residencia' => $request->municipio_residencia, 'telefono' => $request->telefono,
            'correo_electronico' => $request->correo, 'estrato' => $request->estrato,
        ];
        $estudiante->update($dataEstudiante);
        return redirect()->route('IrListaEstudiante')->with('success', 'Datos del estudiante actualizados.');
    }

    // -------------------------------------------------------
    // ✏️ EDITAR MATRÍCULA (Muestra el formulario)
    // -------------------------------------------------------
    public function editarMatricula($id)
    {
        $estudiante = Estudiante::findOrFail($id);
        
        // Obtenemos la última matrícula (o la activa)
        $matricula = Matricula::where('estudiante_id', $id)
                              ->orderBy('id', 'desc')
                              ->first();

        // Necesitamos los programas para llenar el primer select
        $programas = ProgramaAcademico::all();

        return view('estudiantes.actualizar_matricula', compact('estudiante', 'matricula', 'programas'));
    }

    // -------------------------------------------------------
    // 💾 ACTUALIZAR MATRÍCULA (Guarda los cambios)
    // -------------------------------------------------------
    public function actualizarMatricula(Request $request, $id)
    {
        $estudiante = Estudiante::findOrFail($id);
        
        // Validamos los nuevos campos relacionales
        $request->validate([
            'programa_id' => 'required|exists:programas_academicos,id',
            'grado_id'    => 'required|exists:grados,id',
            'grupo_id'    => 'required|exists:grupos,id',
            'anio_lectivo'=> 'required',
            'estado'      => 'required'
        ]);

        // Buscamos la matrícula específica que queremos editar
        // (Si no tienes el ID de la matrícula en el form, usamos la última)
        $matricula = Matricula::where('estudiante_id', $id)
                              ->orderBy('id', 'desc')
                              ->first();

        if ($matricula) {
            $matricula->update([
                'fecha_matricula' => $request->fecha_matricula,
                'anio_lectivo'    => $request->anio_lectivo,
                'estado'          => $request->estado,
                'grado_id'        => $request->grado_id, // Guardamos el ID del grado
                'grupo_id'        => $request->grupo_id, // Guardamos el ID del grupo
                // 'ciclo' y 'semestre' ya no se usan manuales, se deducen del grado
            ]);
        }

        return redirect()->route('IrListaEstudiante')
                         ->with('success', 'Matrícula actualizada correctamente.');
    }
    
    // (Tu método eliminar está bien)
    public function eliminar($id)
    {
        $estudiante = Estudiante::findOrFail($id);
        $estudiante->delete();
        return redirect()->route('IrListaEstudiante')->with('success', 'Estudiante eliminado.');
    }
    // -------------------------------------------------------
    // 📜 VER HISTORIAL DE MATRÍCULAS
    // -------------------------------------------------------
    public function verHistorial($id)
    {
        $estudiante = Estudiante::findOrFail($id);

        // Traemos todas las matrículas con sus relaciones (Grado, Grupo, Programa)
        // Ordenadas de la más reciente a la más antigua
        $matriculas = Matricula::with(['grado.programa', 'grupo'])
                               ->where('estudiante_id', $id)
                               ->orderBy('anio_lectivo', 'desc')
                               ->orderBy('created_at', 'desc')
                               ->get();

        return view('estudiantes.historial_matriculas', compact('estudiante', 'matriculas'));
    }

    /**
     * Mostrar detalles del estudiante con historial de pagos
     */
    public function show($id)
    {
        $estudiante = Estudiante::with(['matriculas.grado', 'matriculas.grupo', 'matriculas.tarifa', 'pagos.detalles.deuda', 'deudas'])
            ->findOrFail($id);

        // Obtener pagos ordenados por fecha descendente
        $pagos = $estudiante->pagos()
            ->where('estado_pago', '!=', 'Anulado')
            ->with(['detalles.deuda'])
            ->orderBy('fecha_pago', 'desc')
            ->get();

        // Calcular estadísticas
        $totalDeuda = $estudiante->deudas()->sum('saldo_pendiente');
        $totalPagado = $estudiante->pagos()->where('estado_pago', 'Completado')->sum('monto_total');
        $deudaPendiente = $estudiante->deudas()->where('estado', '!=', 'Pagado Total')->sum('saldo_pendiente');

        return view('estudiantes.show', compact('estudiante', 'pagos', 'totalDeuda', 'totalPagado', 'deudaPendiente'));
    }
}