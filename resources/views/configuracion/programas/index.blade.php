@extends('layouts.plantilla')
@section('titulo', 'Programas Académicos')
@section('contenido')
<div class="container mt-5">
    <h2 class="text-primary mb-4">🏛️ Programas Académicos</h2>
    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <a href="{{ route('programas.create') }}" class="btn btn-success">➕ Nuevo Programa</a>
            <a href="{{ route('configuracion.index') }}" class="btn btn-secondary">⬅ Volver a Configuración</a>
        </div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr> <th>ID</th> <th>Nombre del Programa</th> <th>Tipo</th> <th>Acciones</th> </tr>
                </thead>
                <tbody>
                    @forelse ($programas as $programa)
                    <tr>
                        <td>{{ $programa->id }}</td>
                        <td>{{ $programa->nombre }}</td>
                        <td><span class="badge {{ $programa->tipo == 'Colegio' ? 'bg-primary' : 'bg-info' }}">{{ $programa->tipo }}</span></td>
                        <td>
                            <a href="{{ route('programas.edit', $programa->id) }}" class="btn btn-sm btn-info">Editar</a>
                            <form action="{{ route('programas.destroy', $programa->id) }}" method="POST" style="display:inline-block; margin-left:6px;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Eliminar este programa?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center">No hay programas creados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection