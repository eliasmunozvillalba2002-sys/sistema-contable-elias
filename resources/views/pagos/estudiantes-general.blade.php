@extends('layouts.plantilla')
@section('titulo', 'Listado General de Estudiantes')
@section('contenido')

<div class="container-fluid mt-4">
    <!-- Título -->
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="fw-bold text-info">
                <i class="fas fa-users me-2"></i>Listado General de Estudiantes
            </h1>
            <p class="text-muted">Vista completa de todos los estudiantes matriculados</p>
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
                    <form method="GET" action="{{ route('pagos.estudiantes-general') }}" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Buscar por nombre o documento</label>
                            <input type="text" name="buscar" class="form-control" placeholder="Nombre o cédula" value="{{ request('buscar') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Grado</label>
                            <select name="grado_id" class="form-control">
                                <option value="">-- Todos los grados --</option>
                                @foreach($grados as $grado)
                                    <option value="{{ $grado->id }}" {{ request('grado_id') == $grado->id ? 'selected' : '' }}>
                                        {{ $grado->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Estado Pago</label>
                            <select name="estado" class="form-control">
                                <option value="">-- Todos --</option>
                                <option value="al-dia" {{ request('estado') == 'al-dia' ? 'selected' : '' }}>Al Día</option>
                                <option value="deudor" {{ request('estado') == 'deudor' ? 'selected' : '' }}>Deudor</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-2"></i>Filtrar
                            </button>
                            <a href="{{ route('pagos.estudiantes-general') }}" class="btn btn-outline-secondary w-100 ms-2">
                                <i class="fas fa-redo me-2"></i>Limpiar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de Estudiantes -->
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light border-bottom">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-table me-2"></i>Estudiantes ({{ $estudiantes->count() }})
                    </h6>
                </div>
                <div class="card-body p-0">
                    @if($estudiantes->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Cédula</th>
                                        <th>Nombre Completo</th>
                                        <th>Grado</th>
                                        <th>Teléfono</th>
                                        <th>Email</th>
                                        <th>Estado Pago</th>
                                        <th>Última Acción</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($estudiantes as $estudiante)
                                        @php
                                            $ultimoPago = $estudiante->pagos()->latest()->first();
                                            $deudaPendiente = $estudiante->deudas()->where('estado', '!=', 'Pagado Total')->sum('saldo_pendiente');
                                        @endphp
                                        <tr>
                                            <td>{{ $estudiante->numero_documento }}</td>
                                            <td>
                                                <strong>{{ $estudiante->nombres }} {{ $estudiante->apellidos }}</strong>
                                            </td>
                                            <td>{{ $estudiante->matriculas->first()?->grado->nombre ?? 'Sin matricula' }}</td>
                                            <td>{{ $estudiante->telefono ?? 'N/A' }}</td>
                                            <td>{{ $estudiante->correo_electronico ?? 'N/A' }}</td>
                                            <td>
                                                @if($deudaPendiente <= 0)
                                                    <span class="badge bg-success">Al Día</span>
                                                @else
                                                    <span class="badge bg-danger">Deudor</span>
                                                    <br><small class="text-danger">${{ number_format($deudaPendiente, 2) }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                @if($ultimoPago)
                                                    {{ $ultimoPago->fecha_pago->format('d/m/Y') }}
                                                    <br><small class="text-muted">Recibo {{ $ultimoPago->numero_recibo }}</small>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('pagos.index', ['numero_documento' => $estudiante->numero_documento]) }}" class="btn btn-sm btn-success" title="Registrar pago">
                                                    <i class="fas fa-money-bill-wave"></i>
                                                </a>
                                                <a href="{{ route('estudiantes.show', $estudiante->id) }}" class="btn btn-sm btn-info" title="Ver detalles">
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
                            <p class="mt-2">No se encontraron estudiantes</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
