@extends('layouts.plantilla')
@section('titulo', 'Editar Programa')
@section('contenido')
<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow-sm">
        <div class="card-header">
            <h2 class="h4">Editar Programa Académico</h2>
        </div>
        <div class="card-body">
            <form action="{{ route('programas.update', $programa->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Nombre del Programa</label>
                    <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $programa->nombre) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tipo</label>
                    <select name="tipo" class="form-select" required>
                        <option value="">Seleccione...</option>
                        <option value="Colegio" {{ old('tipo', $programa->tipo) == 'Colegio' ? 'selected' : '' }}>Colegio</option>
                        <option value="Tecnico" {{ old('tipo', $programa->tipo) == 'Tecnico' ? 'selected' : '' }}>Técnico</option>
                    </select>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <a href="{{ route('programas.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-success">Actualizar Programa</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
