@extends('layouts.plantilla')
@section('titulo', 'Planes de Pago')
@section('contenido')
<div class="container mt-5">
    <h2 class="text-primary mb-4">🗓️ Plantillas de Planes de Pago</h2>
    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <a href="{{ route('planes.create') }}" class="btn btn-success">➕ Nueva Plantilla</a>
            <a href="{{ route('configuracion.index') }}" class="btn btn-secondary">⬅ Volver a Configuración</a>
        </div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr> <th>ID</th> <th>Nombre de la Plantilla</th> <th>N° de Cuotas</th> <th>Acciones</th> </tr>
                </thead>
                <tbody>
                    @forelse ($planes as $plan)
                    <tr>
                        <td>{{ $plan->id }}</td>
                        <td>{{ $plan->nombre_plantilla }}</td>
                        <td>{{ $plan->detalles_count }}</td>
                        <td>
                            <a href="{{ route('planes.showDetalles', $plan->id) }}" class="btn btn-sm btn-primary">Ver/Añadir Cuotas</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center">No hay plantillas creadas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection