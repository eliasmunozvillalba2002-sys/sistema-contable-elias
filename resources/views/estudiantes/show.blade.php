@extends('layouts.plantilla')
@section('titulo', 'Detalles del Estudiante')
@section('contenido')

<div class="container-fluid mt-4">
    <!-- Encabezado -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h1 class="fw-bold text-primary">
                        <i class="fas fa-user-circle me-2"></i>{{ $estudiante->nombres }} {{ $estudiante->apellidos }}
                    </h1>
                    <p class="text-muted">Cédula: {{ $estudiante->numero_documento }}</p>
                </div>
                <div class="text-end">
                    <a href="{{ route('pagos.index', ['numero_documento' => $estudiante->numero_documento]) }}" class="btn btn-success">
                        <i class="fas fa-credit-card me-2"></i>Registrar Pago
                    </a>
                    <a href="{{ route('estudiantes.editarDatos', $estudiante->id) }}" class="btn btn-primary">
                        <i class="fas fa-edit me-2"></i>Editar
                    </a>
                    <a href="{{ route('IrListaEstudiante') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Volver
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs -->
    <ul class="nav nav-tabs mb-4" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button" role="tab">
                <i class="fas fa-info-circle me-2"></i>Información Personal
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="matriculas-tab" data-bs-toggle="tab" data-bs-target="#matriculas" type="button" role="tab">
                <i class="fas fa-book me-2"></i>Matrículas
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="deudas-tab" data-bs-toggle="tab" data-bs-target="#deudas" type="button" role="tab">
                <i class="fas fa-exclamation-circle me-2"></i>Deudas Pendientes
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="pagos-tab" data-bs-toggle="tab" data-bs-target="#pagos" type="button" role="tab">
                <i class="fas fa-history me-2"></i>Historial de Pagos
            </button>
        </li>
    </ul>

    <!-- Contenido de Tabs -->
    <div class="tab-content">
        <!-- TAB 1: Información Personal -->
        <div class="tab-pane fade show active" id="info" role="tabpanel">
            <div class="row">
                <!-- Datos Personales -->
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-light border-bottom">
                            <h6 class="fw-bold mb-0">Datos Personales</h6>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="text-muted small">Nombre</label>
                                    <p class="fw-bold">{{ $estudiante->nombres }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted small">Apellido</label>
                                    <p class="fw-bold">{{ $estudiante->apellidos }}</p>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="text-muted small">Tipo Documento</label>
                                    <p class="fw-bold">{{ $estudiante->tipo_documento ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted small">Número Documento</label>
                                    <p class="fw-bold">{{ $estudiante->numero_documento }}</p>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="text-muted small">Género</label>
                                    <p class="fw-bold">{{ $estudiante->genero ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted small">Fecha Nacimiento</label>
                                    <p class="fw-bold">{{ $estudiante->fecha_nacimiento ? $estudiante->fecha_nacimiento->format('d/m/Y') : 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Datos de Contacto -->
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-light border-bottom">
                            <h6 class="fw-bold mb-0">Datos de Contacto</h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="text-muted small">Teléfono</label>
                                <p class="fw-bold">{{ $estudiante->telefono ?? 'N/A' }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Email</label>
                                <p class="fw-bold">{{ $estudiante->correo_electronico ?? 'N/A' }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Dirección</label>
                                <p class="fw-bold">{{ $estudiante->direccion ?? 'N/A' }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Municipio</label>
                                <p class="fw-bold">{{ $estudiante->municipio_residencia ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: Matrículas -->
        <div class="tab-pane fade" id="matriculas" role="tabpanel">
            @if($estudiante->matriculas->count() > 0)
                @foreach($estudiante->matriculas as $matricula)
                    <div class="card shadow-sm border-0 mb-3">
                        <div class="card-header bg-light">
                            <h6 class="fw-bold mb-0">
                                {{ $matricula->anio_lectivo }} - {{ $matricula->grado->nombre ?? 'N/A' }}
                                <span class="badge bg-info float-end">{{ $matricula->estado }}</span>
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <label class="text-muted small">Programa</label>
                                    <p class="fw-bold">{{ $matricula->grado?->programa->nombre ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-3">
                                    <label class="text-muted small">Grado</label>
                                    <p class="fw-bold">{{ $matricula->grado->nombre ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-3">
                                    <label class="text-muted small">Grupo</label>
                                    <p class="fw-bold">{{ $matricula->grupo->nombre ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-3">
                                    <label class="text-muted small">Tarifa</label>
                                    <p class="fw-bold">${{ number_format($matricula->tarifa?->monto_total_bruto, 2) ?? '0.00' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle me-2"></i>
                    Este estudiante no tiene matrículas registradas
                </div>
            @endif
        </div>

        <!-- TAB 3: Deudas Pendientes -->
        <div class="tab-pane fade" id="deudas" role="tabpanel">
            @php
                $deudasPendientes = $estudiante->deudas()->where('estado', '!=', 'Pagado Total')->get();
            @endphp
            
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body text-center">
                            <h6 class="text-muted">Total Deuda Pendiente</h6>
                            <h3 class="fw-bold text-danger">${{ number_format($deudaPendiente, 2) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body text-center">
                            <h6 class="text-muted">Total Pagado</h6>
                            <h3 class="fw-bold text-success">${{ number_format($totalPagado, 2) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body text-center">
                            <h6 class="text-muted">Deudas Pendientes</h6>
                            <h3 class="fw-bold text-warning">{{ $deudasPendientes->count() }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            @if($deudasPendientes->count() > 0)
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Período</th>
                                        <th>Concepto</th>
                                        <th>Monto Bruto</th>
                                        <th>Saldo Pendiente</th>
                                        <th>Fecha Vencimiento</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($deudasPendientes as $deuda)
                                        <tr>
                                            <td>{{ $deuda->periodo }}</td>
                                            <td>{{ $deuda->tarifa->nombre_concepto ?? 'N/A' }}</td>
                                            <td>${{ number_format($deuda->monto_bruto, 2) }}</td>
                                            <td><strong class="text-danger">${{ number_format($deuda->saldo_pendiente, 2) }}</strong></td>
                                            <td>
                                                {{ is_string($deuda->fecha_vencimiento) ? \Carbon\Carbon::parse($deuda->fecha_vencimiento)->format('d/m/Y') : $deuda->fecha_vencimiento->format('d/m/Y') }}
                                            </td>
                                            <td>
                                                @if($deuda->estaVencida())
                                                    <span class="badge bg-danger">Vencida</span>
                                                @else
                                                    <span class="badge bg-warning">Pendiente</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @else
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    ¡Excelente! Este estudiante no tiene deudas pendientes
                </div>
            @endif
        </div>

        <!-- TAB 4: Historial de Pagos -->
        <div class="tab-pane fade" id="pagos" role="tabpanel">
            @if($pagos->count() > 0)
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Recibo</th>
                                        <th>Período(s) Pagado(s)</th>
                                        <th>Monto</th>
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
                    </div>
                </div>
            @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    No hay pagos registrados para este estudiante
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
