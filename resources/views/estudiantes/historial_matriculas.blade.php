@extends('layouts.plantilla')
@section('titulo', 'Historial Académico')
@section('contenido')

<div class="container py-4">

    {{-- Encabezado del Estudiante --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body d-flex align-items-center p-4">
            <div class="bg-primary text-white rounded-circle d-flex justify-content-center align-items-center me-4" style="width: 60px; height: 60px; font-size: 1.5rem;">
                <i class="fas fa-user-graduate"></i>
            </div>
            <div>
                <h3 class="fw-bold text-dark mb-0">{{ $estudiante->nombres }} {{ $estudiante->apellidos }}</h3>
                <p class="text-muted mb-0">
                    Documento: <strong>{{ $estudiante->numero_documento }}</strong> | 
                    Estado Actual: 
                    @php
                        // Obtenemos el estado de la última matrícula (la primera de la lista)
                        $ultimoEstado = $matriculas->first()->estado ?? 'Sin registro';
                    @endphp
                    <span class="badge bg-secondary">{{ $ultimoEstado }}</span>
                </p>
            </div>
            <div class="ms-auto">
                <a href="{{ route('IrListaEstudiante') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Volver al Directorio
                </a>
            </div>
        </div>
    </div>

    {{-- Título de Sección --}}
    <h4 class="mb-3 text-primary fw-bold">
        <i class="fas fa-history me-2"></i> Historial de Matrículas
    </h4>

    {{-- Tabla de Historial --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-dark">
                        <tr>
                            <th class="ps-4">Año Lectivo</th>
                            <th>Programa Académico</th>
                            <th>Grado / Ciclo</th>
                            <th>Grupo / Aula</th>
                            <th>Fecha Registro</th>
                            <th>Estado Final</th>
                            <th class="text-end pe-4">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($matriculas as $m)
                            <tr>
                                <td class="ps-4 fw-bold text-primary">{{ $m->anio_lectivo }}</td>
                                
                                <td>
                                    {{ $m->grado->programa->nombre ?? '---' }}
                                </td>
                                
                                <td>
                                    <span class="badge bg-info text-dark">{{ $m->grado->nombre ?? '---' }}</span>
                                </td>
                                
                                <td>
                                    @if($m->grupo)
                                        <strong>{{ $m->grupo->nombre }}</strong>
                                    @else
                                        <span class="text-muted fst-italic">Sin Asignar</span>
                                    @endif
                                </td>

                                <td class="small text-muted">
                                    {{ \Carbon\Carbon::parse($m->fecha_matricula)->format('d/m/Y') }}
                                </td>

                                <td>
                                    @if ($m->estado == 'Matriculado')
                                        <span class="badge bg-success">Activo</span>
                                    @elseif ($m->estado == 'Retirado')
                                        <span class="badge bg-danger">Retirado</span>
                                        <div class="small text-danger">{{ $m->fecha_retiro }}</div>
                                    @elseif ($m->estado == 'Egresado')
                                        <span class="badge bg-secondary">Egresado</span>
                                    @else
                                        <span class="badge bg-light text-dark border">{{ $m->estado }}</span>
                                    @endif
                                </td>

                                <td class="text-end pe-4">
                                    {{-- Solo permitimos editar la matrícula si es del año actual (opcional) --}}
                                    @if($m->anio_lectivo == date('Y'))
                                        <a href="{{ route('estudiantes.editarMatricula', $estudiante->id) }}" class="btn btn-sm btn-warning" title="Editar esta matrícula">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @else
                                        <button class="btn btn-sm btn-light text-muted" disabled><i class="fas fa-lock"></i></button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fas fa-folder-open fa-3x mb-3"></i>
                                    <p>No hay historial de matrículas para este estudiante.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection