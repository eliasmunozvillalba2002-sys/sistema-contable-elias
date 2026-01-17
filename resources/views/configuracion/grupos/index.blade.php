@extends('layouts.plantilla')
@section('titulo', 'Listado de Grupos')
@section('contenido')

<div class="container mt-5">
    <h2 class="text-primary mb-4">👥 Listado de Grupos y Aulas</h2>
    
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <a href="{{ route('grupos.create') }}" class="btn btn-success">
                <i class="fas fa-plus"></i> Nuevo Grupo
            </a>
            <a href="{{ route('configuracion.index') }}" class="btn btn-secondary">
                ⬅ Volver a Configuración
            </a>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nombre Grupo</th>
                        <th>Año Lectivo</th>
                        <th>Grado / Nivel</th>
                        <th>Programa</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($grupos as $grupo)
                    <tr>
                        <td class="fw-bold">{{ $grupo->nombre }}</td>
                        <td>
                            <span class="badge bg-info text-dark">{{ $grupo->anio_lectivo }}</span>
                        </td>
                        <td>
                            {{ $grupo->grado->nombre }}
                        </td>
                        <td>
                            <small class="text-muted">
                                {{ $grupo->grado->programa->nombre ?? '---' }}
                            </small>
                        </td>
                        <td>
                            <a href="{{ route('grupos.edit', $grupo->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('grupos.destroy', $grupo->id) }}" method="POST" style="display:inline-block; margin-left:6px;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Eliminar este grupo?')"><i class="fas fa-trash"></i></button>
                            </form>
                            </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            <i class="fas fa-info-circle me-2"></i> No hay grupos creados todavía.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection