<!-- Historial de Pagos del Estudiante -->
<div class="card shadow-sm border-0 mt-4">
    <div class="card-header bg-light border-bottom">
        <h6 class="fw-bold mb-0">
            <i class="fas fa-history me-2"></i>Historial de Pagos
        </h6>
    </div>
    <div class="card-body">
        @if($pagos->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Fecha</th>
                            <th>Recibo</th>
                            <th>Concepto/Período</th>
                            <th>Monto Pagado</th>
                            <th>Método</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pagos as $pago)
                            <tr>
                                <td>{{ $pago->fecha_pago->format('d/m/Y H:i') }}</td>
                                <td><strong>{{ $pago->numero_recibo }}</strong></td>
                                <td>
                                    @foreach($pago->detalles as $detalle)
                                        {{ $detalle->deuda->periodo }}
                                        @if(!$loop->last)<br>@endif
                                    @endforeach
                                </td>
                                <td><strong class="text-success">${{ number_format($pago->monto_total, 2) }}</strong></td>
                                <td><span class="badge bg-primary">{{ $pago->metodo_pago }}</span></td>
                                <td>
                                    <a href="{{ route('pagos.recibo', $pago->id) }}" class="btn btn-sm btn-outline-primary" target="_blank" title="Ver recibo">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('pagos.descargar', $pago->id) }}" class="btn btn-sm btn-outline-secondary" title="Descargar PDF">
                                        <i class="fas fa-download"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info mb-0">
                <i class="fas fa-info-circle me-2"></i>
                No hay pagos registrados para este estudiante
            </div>
        @endif
    </div>
</div>
