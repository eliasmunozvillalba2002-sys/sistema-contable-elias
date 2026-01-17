@extends('layouts.plantilla')
@section('titulo', 'Crear Programa')
@section('contenido')
<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow-sm">
        <div class="card-header">
            <h2 class="h4">Crear Nuevo Programa Académico</h2>
        </div>
        <div class="card-body">
            <form action="{{ route('programas.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nombre del Programa</label>
                    <input type="text" name="nombre" class="form-control" placeholder="Ej: Bachillerato por Ciclos" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tipo</label>
                    <select name="tipo" class="form-select" required>
                        <option value="">Seleccione...</option>
                        <option value="Colegio">Colegio</option>
                        <option value="Tecnico">Técnico</option>
                    </select>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <a href="{{ route('programas.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-success">Guardar Programa</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection