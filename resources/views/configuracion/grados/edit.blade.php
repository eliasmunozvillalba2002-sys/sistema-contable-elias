@extends('layouts.plantilla')
@section('titulo', 'Editar Grado')
@section('contenido')
<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow-sm">
        <div class="card-header">
            <h2 class="h4">Editar Grado / Nivel</h2>
        </div>
        <div class="card-body">
            <form action="{{ route('grados.update', $grado->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Programa al que Pertenece</label>
                    <select name="programa_id" class="form-select" required>
                        <option value="">Seleccione un programa...</option>
                        @foreach($programas as $programa)
                        <option value="{{ $programa->id }}" {{ $grado->programa_id == $programa->id ? 'selected' : '' }}>{{ $programa->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nombre del Grado/Nivel</label>
                    <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $grado->nombre) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Duración</label>
                    <select name="duracion_tipo" class="form-select" required>
                        <option value="Anual" {{ $grado->duracion_tipo == 'Anual' ? 'selected' : '' }}>Anual</option>
                        <option value="Semestral" {{ $grado->duracion_tipo == 'Semestral' ? 'selected' : '' }}>Semestral</option>
                    </select>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <a href="{{ route('grados.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-success">Actualizar Grado</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
