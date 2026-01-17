@extends('layouts.plantilla')
@section('titulo', 'Grados y Niveles')
@section('contenido')
<div class="container mt-5">
    <h2 class="text-primary mb-4">🎓 Grados y Niveles</h2>
    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <a href="{{ route('grados.create') }}" class="btn btn-success">➕ Nuevo Grado/Nivel</a>
            <a href="{{ route('configuracion.index') }}" class="btn btn-secondary">⬅ Volver a Configuración</a>
        </div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr> <th>ID</th> <th>Nombre del Grado/Nivel</th> <th>Programa al que Pertenece</th> <th>Duración</th> <th>Acciones</th> </tr>
                </thead>
                <tbody>
                    @forelse ($grados as $grado)
                    <tr>
                        <td>{{ $grado->id }}</td>
                        <td>{{ $grado->nombre }}</td>
                        <td>{{ $grado->programa->nombre }} ({{ $grado->programa->tipo }})</td>
                        <td>{{ $grado->duracion_tipo }}</td>
                        <td>
                            <a href="{{ route('grados.edit', $grado->id) }}" class="btn btn-sm btn-info">Editar</a>
                            <form action="{{ route('grados.destroy', $grado->id) }}" method="POST" style="display:inline-block; margin-left:6px;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Eliminar este grado?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center">No hay grados creados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection