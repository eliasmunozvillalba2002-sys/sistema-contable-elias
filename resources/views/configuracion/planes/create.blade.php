@extends('layouts.plantilla')
@section('titulo', 'Crear Plantilla de Pago')
@section('contenido')
<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow-sm">
        <div class="card-header">
            <h2 class="h4">Crear Nueva Plantilla de Pagos</h2>
        </div>
        <div class="card-body">
            <form action="{{ route('planes.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nombre de la Plantilla</label>
                    <input type="text" name="nombre_plantilla" class="form-control" placeholder="Ej: Pensión Colegio (10 Meses), Técnico (4 Cortes)" required>
                    <small class="text-muted">Este es el nombre de la plantilla (Ej: "Pensión Anual"). Luego le añadirás las cuotas (Ej: "Febrero", "Marzo"...)</small>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <a href="{{ route('planes.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-success">Guardar y Añadir Cuotas ➔</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection