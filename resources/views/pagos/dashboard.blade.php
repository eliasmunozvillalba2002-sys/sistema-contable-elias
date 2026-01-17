@extends('layouts.plantilla')
@section('titulo', 'Dashboard de Pagos')
@section('contenido')

<div class="container-fluid mt-4">
    <!-- Título -->
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="fw-bold text-primary">
                <i class="fas fa-chart-line me-2"></i>Dashboard de Pagos
            </h1>
            <p class="text-muted">Resumen general de recaudación y deudas pendientes</p>
        </div>
    </div>

    <!-- Navegación Rápida -->
    <div class="row mb-3">
        <div class="col-md-12">
            @include('components.pagos-nav')
        </div>
    </div>

    <!-- Tarjetas de Estadísticas -->
    <div class="row mb-4">
        <!-- Total Recaudado -->
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <i class="fas fa-money-bill-wave text-success" style="font-size: 2.5rem;"></i>
                    <h6 class="card-title mt-3 text-muted">Total Recaudado</h6>
                    <h3 class="fw-bold text-success">${{ number_format($totalRecaudado, 2) }}</h3>
                    <small class="text-muted">Este mes</small>
                </div>
            </div>
        </div>

        <!-- Total Deuda Pendiente -->
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <i class="fas fa-exclamation-circle text-danger" style="font-size: 2.5rem;"></i>
                    <h6 class="card-title mt-3 text-muted">Deuda Pendiente</h6>
                    <h3 class="fw-bold text-danger">${{ number_format($totalDeudaPendiente, 2) }}</h3>
                    <small class="text-muted">Total adeudado</small>
                </div>
            </div>
        </div>

        <!-- Estudiantes Deudores -->
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <i class="fas fa-user-slash text-warning" style="font-size: 2.5rem;"></i>
                    <h6 class="card-title mt-3 text-muted">Estudiantes Deudores</h6>
                    <h3 class="fw-bold text-warning">{{ $estudiantesDeudores }}</h3>
                    <small class="text-muted">Con deudas pendientes</small>
                </div>
            </div>
        </div>

        <!-- Total Estudiantes -->
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <i class="fas fa-users text-info" style="font-size: 2.5rem;"></i>
                    <h6 class="card-title mt-3 text-muted">Total Estudiantes</h6>
                    <h3 class="fw-bold text-info">{{ $totalEstudiantes }}</h3>
                    <small class="text-muted">Matriculados</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Botones de Acceso Rápido -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="card-title fw-bold mb-3">Acciones Rápidas</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('pagos.index') }}" class="btn btn-primary">
                            <i class="fas fa-plus-circle me-2"></i>Registrar Pago
                        </a>
                        <a href="{{ route('pagos.estudiantes-deudores') }}" class="btn btn-warning">
                            <i class="fas fa-list me-2"></i>Ver Deudores
                        </a>
                        <a href="{{ route('pagos.estudiantes-general') }}" class="btn btn-info">
                            <i class="fas fa-users me-2"></i>Todos Estudiantes
                        </a>
                        <a href="{{ route('pagos.historial') }}" class="btn btn-secondary">
                            <i class="fas fa-history me-2"></i>Historial Pagos
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Últimos Pagos Registrados -->
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light border-bottom">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-recent me-2"></i>Últimos 10 Pagos Registrados
                    </h6>
                </div>
                <div class="card-body p-0">
                    @if($ultimosPagos->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Recibo</th>
                                        <th>Estudiante</th>
                                        <th>Monto</th>
                                        <th>Método</th>
                                        <th>Fecha</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($ultimosPagos as $pago)
                                        <tr>
                                            <td><strong>{{ $pago->numero_recibo }}</strong></td>
                                            <td>{{ $pago->estudiante->nombres }} {{ $pago->estudiante->apellidos }}</td>
                                            <td><strong>${{ number_format($pago->monto_total, 2) }}</strong></td>
                                            <td><span class="badge bg-info">{{ $pago->metodo_pago }}</span></td>
                                            <td>{{ $pago->fecha_pago->format('d/m/Y H:i') }}</td>
                                            <td>
                                                <a href="{{ route('pagos.recibo', $pago->id) }}" class="btn btn-sm btn-outline-primary" target="_blank">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-4 text-center text-muted">
                            <i class="fas fa-inbox" style="font-size: 2rem;"></i>
                            <p class="mt-2">No hay pagos registrados aún</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
