@extends('layouts.plantilla')
@section('titulo', 'Historial de Pagos')
@section('contenido')

<div class="container-fluid mt-4">
    <!-- Título -->
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="fw-bold text-secondary">
                <i class="fas fa-history me-2"></i>Historial de Pagos
            </h1>
            <p class="text-muted">Registro completo de todos los pagos registrados en el sistema</p>
        </div>
    </div>
    <!-- Navegación Rápida -->
    <div class="row mb-3">
        <div class="col-md-12">
            @include('components.pagos-nav')
        </div>
    </div>
    <!-- Filtros -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <form method="GET" action="{{ route('pagos.historial') }}" class="row g-3">
                        <div class="col-md-2">
                            <label class="form-label">Buscar estudiante</label>
                            <input type="text" name="estudiante" class="form-control" placeholder="Nombre o cédula" value="{{ request('estudiante') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Desde</label>
                            <input type="date" name="fecha_desde" class="form-control" value="{{ request('fecha_desde') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Hasta</label>
                            <input type="date" name="fecha_hasta" class="form-control" value="{{ request('fecha_hasta') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Método Pago</label>
                            <select name="metodo" class="form-control">
                                <option value="">-- Todos --</option>
                                <option value="Efectivo" {{ request('metodo') == 'Efectivo' ? 'selected' : '' }}>Efectivo</option>
                                <option value="Transferencia" {{ request('metodo') == 'Transferencia' ? 'selected' : '' }}>Transferencia</option>
                                <option value="Tarjeta" {{ request('metodo') == 'Tarjeta' ? 'selected' : '' }}>Tarjeta</option>
                                <option value="Cheque" {{ request('metodo') == 'Cheque' ? 'selected' : '' }}>Cheque</option>
                                <option value="En Línea" {{ request('metodo') == 'En Línea' ? 'selected' : '' }}>En Línea</option>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex align-items-end gap-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-2"></i>Filtrar
                            </button>
                            <a href="{{ route('pagos.historial') }}" class="btn btn-outline-secondary w-100">
                                <i class="fas fa-redo me-2"></i>Limpiar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Resumen de filtro -->
    @if($filtroActivo)
        <div class="row mb-3">
            <div class="col-md-12">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    Mostrando resultados de {{ $pagos->count() }} pago(s)
                    @if($montoTotal > 0)
                        | Total: <strong>${{ number_format($montoTotal, 2) }}</strong>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Tabla de Historial -->
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light border-bottom">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-table me-2"></i>Pagos Registrados ({{ $pagos->count() }})
                    </h6>
                </div>
                <div class="card-body p-0">
                    @if($pagos->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Recibo</th>
                                        <th>Estudiante</th>
                                        <th>Monto Total</th>
                                        <th>Descuento</th>
                                        <th>Monto Neto</th>
                                        <th>Método</th>
                                        <th>Fecha Pago</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pagos as $pago)
                                        <tr>
                                            <td><strong>{{ $pago->numero_recibo }}</strong></td>
                                            <td>
                                                <strong>{{ $pago->estudiante->nombres }} {{ $pago->estudiante->apellidos }}</strong>
                                                <br><small class="text-muted">{{ $pago->estudiante->numero_documento }}</small>
                                            </td>
                                            <td>${{ number_format($pago->monto_subtotal, 2) }}</td>
                                            <td>
                                                @if($pago->descuento_total > 0)
                                                    <span class="badge bg-info">${{ number_format($pago->descuento_total, 2) }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td><strong class="text-success">${{ number_format($pago->monto_total, 2) }}</strong></td>
                                            <td>
                                                <span class="badge bg-primary">{{ $pago->metodo_pago }}</span>
                                            </td>
                                            <td>{{ $pago->fecha_pago->format('d/m/Y H:i') }}</td>
                                            <td>
                                                @if($pago->estado_pago === 'Completado')
                                                    <span class="badge bg-success">Completado</span>
                                                @elseif($pago->estado_pago === 'Anulado')
                                                    <span class="badge bg-danger">Anulado</span>
                                                @else
                                                    <span class="badge bg-warning">Pendiente</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('pagos.recibo', $pago->id) }}" class="btn btn-sm btn-outline-primary" target="_blank" title="Ver recibo">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                @if($pago->estado_pago !== 'Anulado')
                                                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalAnular{{ $pago->id }}" title="Anular pago">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>

                                        <!-- Modal para Anular -->
                                        <div class="modal fade" id="modalAnular{{ $pago->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form action="{{ route('pagos.anular', $pago->id) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Anular Pago</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p>¿Estás seguro de que deseas anular este pago?</p>
                                                            <p><strong>Recibo:</strong> {{ $pago->numero_recibo }}</p>
                                                            <p><strong>Monto:</strong> ${{ number_format($pago->monto_total, 2) }}</p>
                                                            <div class="mb-3">
                                                                <label class="form-label">Razón de la anulación</label>
                                                                <textarea name="razon_anulacion" class="form-control" rows="3" required></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                            <button type="submit" class="btn btn-danger">Anular Pago</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-4 text-center text-muted">
                            <i class="fas fa-inbox" style="font-size: 2rem;"></i>
                            <p class="mt-2">No se encontraron pagos con los filtros especificados</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
