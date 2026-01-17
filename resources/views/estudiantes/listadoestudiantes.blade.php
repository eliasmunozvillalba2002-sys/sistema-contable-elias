@extends('layouts.plantilla')

@section('titulo', 'Directorio de Estudiantes')

@section('contenido')

<div class="container-fluid px-3"> {{-- Padding lateral reducido --}}
    
    {{-- 1. ENCABEZADO COMPACTO --}}
    <div class="d-flex justify-content-between align-items-center my-3">
        <h4 class="fw-bold text-primary m-0">
            <i class="fas fa-users me-2"></i>Directorio General
        </h4>
        <a href="{{ route('IrNuevoEstudiante') }}" class="btn btn-success btn-sm shadow-sm fw-bold px-3">
            <i class="fas fa-plus me-1"></i> Nuevo
        </a>
    </div>

    {{-- 2. BARRA DE FILTROS (Diseño Horizontal para ahorrar espacio) --}}
    <div class="bg-white p-3 rounded shadow-sm mb-3 border">
        <form method="GET" action="{{ route('IrListaEstudiante') }}">
            <div class="row g-2 align-items-center">
                
                {{-- Filtro Texto --}}
                <div class="col-md-3">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="buscar" value="{{ request('buscar') }}" class="form-control" placeholder="Buscar nombre o doc...">
                    </div>
                </div>

                {{-- Filtro Programa --}}
                <div class="col-md-2">
                    <select name="programa_id" class="form-select form-select-sm">
                        <option value="">- Programa -</option>
                        @foreach($programas as $prog)
                            <option value="{{ $prog->id }}" {{ request('programa_id') == $prog->id ? 'selected' : '' }}>
                                {{ Str::limit($prog->nombre, 15) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filtro Grado --}}
                <div class="col-md-2">
                    <select name="grado_id" class="form-select form-select-sm">
                        <option value="">- Grado -</option>
                        @foreach($grados as $grad)
                            <option value="{{ $grad->id }}" {{ request('grado_id') == $grad->id ? 'selected' : '' }}>
                                {{ $grad->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filtro Grupo --}}
                <div class="col-md-1">
                    <select name="grupo_id" class="form-select form-select-sm">
                        <option value="">- Grp -</option>
                        @foreach($grupos as $grup)
                            <option value="{{ $grup->id }}" {{ request('grupo_id') == $grup->id ? 'selected' : '' }}>
                                {{ $grup->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filtro Estado --}}
                <div class="col-md-2">
                    <select name="estado" class="form-select form-select-sm">
                        <option value="todos">Todos</option>
                        <option value="Matriculado" {{ request('estado') == 'Matriculado' ? 'selected' : '' }}>Matriculado</option>
                        <option value="Retirado" {{ request('estado') == 'Retirado' ? 'selected' : '' }}>Retirado</option>
                        <option value="Egresado" {{ request('estado') == 'Egresado' ? 'selected' : '' }}>Egresado</option>
                    </select>
                </div>

                {{-- Botones --}}
                <div class="col-md-2 d-flex gap-1">
                    <button class="btn btn-primary btn-sm w-100" title="Aplicar Filtros"><i class="fas fa-filter"></i></button>
                    <a href="{{ route('IrListaEstudiante') }}" class="btn btn-outline-secondary btn-sm" title="Limpiar"><i class="fas fa-sync-alt"></i></a>
                </div>
            </div>
        </form>
    </div>

    {{-- MENSAJES FLASH --}}
    @if (session('success'))
        <div class="alert alert-success py-2 text-center small mb-2">{{ session('success') }}</div>
    @endif

    {{-- 3. TABLA DE DATOS COMPACTA --}}
    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                {{-- 'table-sm' reduce la altura de las filas --}}
                <table class="table table-sm table-hover align-middle mb-0">
                    <thead class="bg-light text-dark border-bottom">
                        <tr class="small text-uppercase text-muted">
                            <th class="ps-3 py-2">Estudiante</th>
                            <th>Programa / Grado</th>
                            <th>Aula</th>
                            <th>Contacto</th>
                            <th class="text-center">Estado</th>
                            <th class="text-end pe-3">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="small"> {{-- Fuente un poco más pequeña para ver más --}}
                        @forelse ($estudiantes as $e)
                            <tr>
                                {{-- Estudiante --}}
                                <td class="ps-3 py-2">
                                    <div class="fw-bold text-dark text-uppercase">{{ $e->apellidos }} {{ $e->nombres }}</div>
                                    <div class="text-muted small">
                                        <i class="far fa-id-card me-1"></i>{{ $e->numero_documento }}
                                    </div>
                                </td>

                                {{-- Académico --}}
                                <td>
                                    <div class="fw-bold text-primary">{{ $e->grado_nombre ?? 'Sin Grado' }}</div>
                                    <div class="text-muted small">{{ Str::limit($e->programa_nombre, 20) }}</div>
                                </td>

                                {{-- Grupo --}}
                                <td>
                                    @if($e->grupo_nombre)
                                        <span class="badge bg-light text-dark border">{{ $e->grupo_nombre }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                {{-- Contacto --}}
                                <td>
                                    @if($e->telefono) 
                                        <div><i class="fas fa-phone-alt text-success me-1"></i>{{ $e->telefono }}</div> 
                                    @endif
                                    @if($e->municipio_residencia)
                                        <div class="text-muted">{{ $e->municipio_residencia }}</div>
                                    @endif
                                </td>

                                {{-- Estado --}}
                                <td class="text-center">
                                    @if ($e->estado == 'Matriculado')
                                        <span class="badge bg-success">Activo</span>
                                    @elseif ($e->estado == 'Retirado')
                                        <span class="badge bg-danger">Retirado</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $e->estado }}</span>
                                    @endif
                                </td>

                                {{-- Acciones (Dropdown compacto) --}}
                                <td class="text-end pe-3">
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-sm border dropdown-toggle py-0 px-2" type="button" data-bs-toggle="dropdown">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu shadow border-0 dropdown-menu-end">
                                            <li><a class="dropdown-item small" href="{{ route('estudiantes.editarDatos', $e->id) }}"><i class="fas fa-user-edit me-2 text-primary"></i>Datos Personales</a></li>
                                            <li><a class="dropdown-item small" href="{{ route('estudiantes.editarMatricula', $e->id) }}"><i class="fas fa-graduation-cap me-2 text-warning"></i>Matrícula</a></li>
                                            <li><a class="dropdown-item small" href="{{ route('estudiantes.historial', $e->id) }}"><i class="fas fa-history me-2 text-info"></i>Historial</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <form action="{{ route('estudiantes.eliminar', $e->id) }}" method="POST">
                                                    @csrf @method('DELETE')
                                                    <button class="dropdown-item small text-danger" onclick="return confirm('¿Eliminar?')"><i class="fas fa-trash-alt me-2"></i>Eliminar</button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    No se encontraron resultados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        {{-- Paginación Compacta --}}
        @if($estudiantes->hasPages())
            <div class="card-footer bg-white py-2 d-flex justify-content-end">
                {{ $estudiantes->links() }} 
                {{-- Nota: Si usas Bootstrap 5, la paginación puede ser grande. 
                   Podemos forzarla a ser pequeña con CSS o publicando las vistas de paginación, 
                   pero por ahora esto debería funcionar bien. --}}
            </div>
        @endif
    </div>

    <div class="text-start">
        <a href="{{ route('IrPanel') }}" class="text-decoration-none text-muted small">
            <i class="fas fa-arrow-left me-1"></i> Volver al Panel
        </a>
    </div>
</div>

@endsection