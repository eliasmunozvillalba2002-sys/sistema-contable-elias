@extends('layouts.plantilla')
@section('titulo', 'Editar Grupo')
@section('contenido')
<div class="container mt-5" style="max-width: 700px;">
    <div class="card shadow-sm">
        <div class="card-header">
            <h2 class="h4">Editar Grupo / Aula</h2>
        </div>
        <div class="card-body">
            <form action="{{ route('grupos.update', $grupo->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Grado</label>
                    <select name="grado_id" class="form-select" required>
                        <option value="">Seleccione un grado...</option>
                        @foreach($grados as $g)
                            <option value="{{ $g->id }}" {{ $grupo->grado_id == $g->id ? 'selected' : '' }}>{{ $g->nombre }} ({{ $g->programa->nombre ?? '' }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nombre del Grupo</label>
                    <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $grupo->nombre) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Año Lectivo</label>
                    <input type="text" name="anio_lectivo" class="form-control" value="{{ old('anio_lectivo', $grupo->anio_lectivo) }}" required>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('grupos.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button class="btn btn-success">Actualizar Grupo</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
