<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Estudiante;
use App\Models\Deuda;
use App\Models\Pago;
use App\Models\Grado;
use App\Services\PagoService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;

class PagosController extends Controller
{
    protected $pagoService;

    public function __construct(PagoService $pagoService)
    {
        $this->pagoService = $pagoService;
    }

    /**
     * Mostrar formulario de búsqueda de estudiante y deudas pendientes
     */
    public function index(Request $request)
    {
        $estudiante = null;
        $deudas = collect();
        $estadoCuenta = null;

        if ($request->filled('numero_documento')) {
            $estudiante = Estudiante::where('numero_documento', $request->numero_documento)
                ->orWhere('correo_electronico', $request->numero_documento)
                ->first();
            
            if ($estudiante) {
                // Obtener deudas pendientes y parcialmente pagadas
                $deudas = $this->pagoService->obtenerDeudasPendientes($estudiante->id);
                
                // Obtener estado de cuenta completo
                $estadoCuenta = $this->pagoService->obtenerEstadoCuenta($estudiante->id);
            }
        }

        return view('pagos.index', compact('estudiante', 'deudas', 'estadoCuenta'));
    }

    /**
     * Procesar el pago (crear registro)
     */
    public function store(Request $request)
    {
        $request->validate([
            'estudiante_id' => 'required|exists:estudiantes,id',
            'deudas_seleccionadas' => 'required|array', // Array: [deuda_id => monto_a_pagar]
            'monto_total_pagar' => 'required|numeric|min:0.01',
            'metodo_pago' => 'required|in:Efectivo,Transferencia,Tarjeta,Cheque,En Línea',
            'descuento_total' => 'nullable|numeric|min:0',
        ]);

        try {
            // Preparar deudas a pagar (convertir array de string a array asociativo)
            $deudas_a_pagar = [];
            foreach ($request->deudas_seleccionadas as $item) {
                // Si viene en formato "deuda_id:monto"
                if (strpos($item, ':') !== false) {
                    [$deuda_id, $monto] = explode(':', $item);
                    $deudas_a_pagar[$deuda_id] = (float)$monto;
                }
            }

            // Crear pago usando el servicio
            $pago = $this->pagoService->crearPago(
                estudiante_id: $request->estudiante_id,
                deudas_a_pagar: $deudas_a_pagar,
                metodo_pago: $request->metodo_pago,
                usuario_id: auth()->id() ?? session('usuario_id') ?? 1,
                descuento_total: $request->descuento_total ?? 0,
                observaciones: $request->observaciones,
                referencia_externa: $request->referencia_externa
            );

            return redirect()->route('pagos.recibo', $pago->id)
                ->with('success', "Pago registrado exitosamente. Recibo: {$pago->numero_recibo}");

        } catch (\Exception $e) {
            return back()
                ->with('error', 'Error al procesar pago: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Mostrar recibo de pago (vista previa)
     */
    public function verRecibo($id)
    {
        $pago = Pago::with(['estudiante', 'detalles.deuda.tarifa', 'usuario'])
            ->findOrFail($id);

        return view('pagos.recibo', compact('pago'));
    }

    /**
     * Generar PDF del recibo
     */
    public function generarRecibo($id)
    {
        $pago = Pago::with(['estudiante', 'detalles.deuda.tarifa', 'usuario'])
            ->findOrFail($id);

        $pdf = Pdf::loadView('pagos.pdf_recibo', compact('pago'));

        return $pdf->stream('Recibo-' . $pago->numero_recibo . '.pdf');
    }

    /**
     * Descargar PDF del recibo
     */
    public function descargarRecibo($id)
    {
        $pago = Pago::with(['estudiante', 'detalles.deuda.tarifa', 'usuario'])
            ->findOrFail($id);

        $pdf = Pdf::loadView('pagos.pdf_recibo', compact('pago'));

        return $pdf->download('Recibo-' . $pago->numero_recibo . '.pdf');
    }

    /**
     * Anular un pago
     */
    public function anular(Request $request, $id)
    {
        $request->validate([
            'razon_anulacion' => 'required|string|min:10',
        ]);

        try {
            $pago = $this->pagoService->anularPago(
                pago_id: $id,
                razon: $request->razon_anulacion,
                usuario_id: auth()->id() ?? session('usuario_id') ?? 1
            );

            return back()->with('success', "Pago {$pago->numero_recibo} anulado exitosamente");

        } catch (\Exception $e) {
            return back()->with('error', 'Error al anular pago: ' . $e->getMessage());
        }
    }

    /**
     * API: Obtener deudas pendientes en JSON (para AJAX)
     */
    public function obtenerDeudas($estudiante_id)
    {
        try {
            $deudas = $this->pagoService->obtenerDeudasPendientes($estudiante_id);
            
            return response()->json([
                'success' => true,
                'deudas' => $deudas->map(fn($d) => [
                    'id' => $d->id,
                    'periodo' => $d->periodo,
                    'monto_a_pagar' => $d->monto_a_pagar,
                    'saldo_pendiente' => $d->saldo_pendiente,
                    'estado' => $d->estado,
                    'fecha_vencimiento' => $d->fecha_vencimiento->format('d/m/Y'),
                    'dias_vencimiento' => $d->obtenerDiasAlVencimiento(),
                    'tarifa' => $d->tarifa?->nombre,
                ]),
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    /**
     * API: Validar pago antes de procesar
     */
    public function validarPago(Request $request)
    {
        try {
            $deudas_a_pagar = [];
            foreach ($request->deudas_seleccionadas ?? [] as $item) {
                if (strpos($item, ':') !== false) {
                    [$deuda_id, $monto] = explode(':', $item);
                    $deudas_a_pagar[$deuda_id] = (float)$monto;
                }
            }

            $monto_total = array_sum($deudas_a_pagar);

            return response()->json([
                'success' => true,
                'monto_subtotal' => $monto_total,
                'monto_total' => $monto_total - ($request->descuento_total ?? 0),
                'cantidad_deudas' => count($deudas_a_pagar),
            ]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    /**
     * Listar pagos realizados
     */
    public function listado(Request $request)
    {
        $pagos = Pago::with(['estudiante', 'usuario'])
            ->when($request->filled('numero_documento'), function ($query) use ($request) {
                $query->whereHas('estudiante', fn($q) => 
                    $q->where('numero_documento', $request->numero_documento)
                );
            })
            ->when($request->filled('numero_recibo'), function ($query) use ($request) {
                $query->where('numero_recibo', 'like', '%' . $request->numero_recibo . '%');
            })
            ->when($request->filled('fecha_desde'), function ($query) use ($request) {
                $query->whereDate('fecha_pago', '>=', $request->fecha_desde);
            })
            ->when($request->filled('fecha_hasta'), function ($query) use ($request) {
                $query->whereDate('fecha_pago', '<=', $request->fecha_hasta);
            })
            ->when($request->filled('estado'), function ($query) use ($request) {
                $query->where('estado_pago', $request->estado);
            })
            ->orderBy('fecha_pago', 'desc')
            ->paginate(20);

        return view('pagos.listado', compact('pagos'));
    }

    /**
     * Dashboard de Pagos - Estadísticas generales
     */
    public function dashboard()
    {
        // Estadísticas generales
        $totalRecaudado = Pago::where('estado_pago', 'Completado')
            ->whereMonth('fecha_pago', date('m'))
            ->whereYear('fecha_pago', date('Y'))
            ->sum('monto_total');

        $totalDeudaPendiente = Deuda::where('estado', '!=', 'Pagado Total')
            ->sum('saldo_pendiente');

        // Contar estudiantes deudores únicos
        $estudiantesDeudores = Deuda::where('estado', '!=', 'Pagado Total')
            ->distinct('estudiante_id')
            ->count('estudiante_id');

        $totalEstudiantes = Estudiante::count();

        // Últimos 10 pagos
        $ultimosPagos = Pago::with(['estudiante', 'usuario'])
            ->where('estado_pago', 'Completado')
            ->orderBy('fecha_pago', 'desc')
            ->limit(10)
            ->get();

        return view('pagos.dashboard', compact(
            'totalRecaudado',
            'totalDeudaPendiente',
            'estudiantesDeudores',
            'totalEstudiantes',
            'ultimosPagos'
        ));
    }

    /**
     * Listado de Estudiantes Deudores
     */
    public function estudianteDeudores(Request $request)
    {
        $query = Deuda::where('estado', '!=', 'Pagado Total')
            ->with(['estudiante', 'estudiante.matriculas.grado'])
            ->distinct();

        // Filtro por búsqueda
        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->whereHas('estudiante', fn($q) =>
                $q->where('nombres', 'like', "%$buscar%")
                    ->orWhere('apellidos', 'like', "%$buscar%")
                    ->orWhere('numero_documento', 'like', "%$buscar%")
            );
        }

        // Filtro por grado
        if ($request->filled('grado_id')) {
            $query->whereHas('estudiante.matriculas', fn($q) =>
                $q->where('grado_id', $request->grado_id)
            );
        }

        // Filtro por deuda mínima
        if ($request->filled('deuda_min')) {
            $deudaMin = (float)$request->deuda_min;
            $query->where('saldo_pendiente', '>=', $deudaMin);
        }

        $deudores = $query->orderBy('saldo_pendiente', 'desc')->get();
        $grados = Grado::all();

        return view('pagos.estudiantes-deudores', compact('deudores', 'grados'));
    }

    /**
     * Listado General de Estudiantes
     */
    public function estudiantesGeneral(Request $request)
    {
        $query = Estudiante::with(['matriculas.grado', 'pagos', 'deudas'])
            ->distinct();

        // Filtro por búsqueda
        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where('nombres', 'like', "%$buscar%")
                ->orWhere('apellidos', 'like', "%$buscar%")
                ->orWhere('numero_documento', 'like', "%$buscar%");
        }

        // Filtro por grado
        if ($request->filled('grado_id')) {
            $query->whereHas('matriculas', fn($q) =>
                $q->where('grado_id', $request->grado_id)
            );
        }

        // Filtro por estado de pago
        if ($request->filled('estado')) {
            if ($request->estado === 'deudor') {
                $query->whereHas('deudas', fn($q) =>
                    $q->where('estado', '!=', 'Pagado Total')
                );
            } elseif ($request->estado === 'al-dia') {
                $query->doesntHave('deudas')
                    ->orWhereDoesntHave('deudas', fn($q) =>
                        $q->where('estado', '!=', 'Pagado Total')
                    );
            }
        }

        $estudiantes = $query->orderBy('nombres')->get();
        $grados = Grado::all();

        return view('pagos.estudiantes-general', compact('estudiantes', 'grados'));
    }

    /**
     * Historial General de Pagos
     */
    public function historialPagos(Request $request)
    {
        $query = Pago::with(['estudiante', 'usuario'])
            ->where('estado_pago', '!=', 'Anulado')
            ->distinct();

        // Filtro por estudiante
        if ($request->filled('estudiante')) {
            $buscar = $request->estudiante;
            $query->whereHas('estudiante', fn($q) =>
                $q->where('nombres', 'like', "%$buscar%")
                    ->orWhere('apellidos', 'like', "%$buscar%")
                    ->orWhere('numero_documento', 'like', "%$buscar%")
            );
        }

        // Filtro por fechas
        if ($request->filled('fecha_desde')) {
            $query->whereDate('fecha_pago', '>=', $request->fecha_desde);
        }
        if ($request->filled('fecha_hasta')) {
            $query->whereDate('fecha_pago', '<=', $request->fecha_hasta);
        }

        // Filtro por método
        if ($request->filled('metodo')) {
            $query->where('metodo_pago', $request->metodo);
        }

        $pagos = $query->orderBy('fecha_pago', 'desc')->get();
        
        $montoTotal = $pagos->sum('monto_total');
        $filtroActivo = $request->filled('estudiante') || $request->filled('fecha_desde') || 
                        $request->filled('fecha_hasta') || $request->filled('metodo');

        return view('pagos.historial', compact('pagos', 'montoTotal', 'filtroActivo'));
    }
}