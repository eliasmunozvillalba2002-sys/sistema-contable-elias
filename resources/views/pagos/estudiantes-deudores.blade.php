@extends('layouts.plantilla')
@section('titulo', 'Estudiantes Deudores')
@section('contenido')

<div class="container-fluid mt-4">
    <!-- Título -->
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="fw-bold text-danger">
                <i class="fas fa-exclamation-circle me-2"></i>Estudiantes Deudores
            </h1>
            <p class="text-muted">Listado de estudiantes con deudas pendientes</p>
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
                    <form method="GET" action="{{ route('pagos.estudiantes-deudores') }}" class="row g-3">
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
                            <label class="form-label">Deuda mínima</label>
                            <input type="number" name="deuda_min" class="form-control" placeholder="Ej: 100000" step="1000" value="{{ request('deuda_min') }}">
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-2"></i>Filtrar
                            </button>
                            <a href="{{ route('pagos.estudiantes-deudores') }}" class="btn btn-outline-secondary w-100 ms-2">
                                <i class="fas fa-redo me-2"></i>Limpiar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de Deudores -->
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light border-bottom">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-table me-2"></i>Estudiantes Deudores ({{ $deudores->count() }})
                    </h6>
                </div>
                <div class="card-body p-0">
                    @if($deudores->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Cédula</th>
                                        <th>Nombre</th>
                                        <th>Grado</th>
                                        <th>Monto Deudado</th>
                                        <th>Deuda Vencida</th>
                                        <th>Días Vencimiento</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($deudores as $deuda)
                                        <tr>
                                            <td>{{ $deuda->estudiante->numero_documento }}</td>
                                            <td>
                                                <strong>{{ $deuda->estudiante->nombres }} {{ $deuda->estudiante->apellidos }}</strong>
                                            </td>
                                            <td>{{ $deuda->estudiante->matriculas->first()?->grado->nombre ?? 'N/A' }}</td>
                                            <td>
                                                <strong class="text-danger">${{ number_format($deuda->saldo_pendiente, 2) }}</strong>
                                            </td>
                                            <td>
                                                @if($deuda->estaVencida())
                                                    <span class="badge bg-danger">Vencida</span>
                                                @else
                                                    <span class="badge bg-warning">Al día</span>
                                                @endif
                                            </td>
                                            <td>
                                                @php
                                                    $dias = $deuda->obtenerDiasAlVencimiento();
                                                @endphp
                                                @if($dias < 0)
                                                    <span class="badge bg-danger">{{ abs($dias) }} días</span>
                                                @else
                                                    <span class="badge bg-info">{{ $dias }} días</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark">{{ $deuda->estado }}</span>
                                            </td>
                                            <td>
                                                <a href="{{ route('pagos.index', ['numero_documento' => $deuda->estudiante->numero_documento]) }}" class="btn btn-sm btn-success" title="Registrar pago">
                                                    <i class="fas fa-money-bill-wave"></i>
                                                </a>
                                                <a href="{{ route('estudiantes.show', $deuda->estudiante->id) }}" class="btn btn-sm btn-info" title="Ver estudiante">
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
                            <i class="fas fa-check-circle" style="font-size: 2rem;"></i>
                            <p class="mt-2">¡Excelente! No hay estudiantes con deudas pendientes</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
