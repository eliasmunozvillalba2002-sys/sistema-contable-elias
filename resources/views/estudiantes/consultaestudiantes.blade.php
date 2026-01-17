@extends('layouts.plantilla')

@section('titulo', 'Gestión de Estudiantes')

@section('contenido')

<div class="container">
    
    {{-- Encabezado Moderno --}}
    <header class="text-center mb-5">
        <div class="d-inline-block p-3 rounded-circle bg-primary text-white mb-3 shadow-sm">
            <i class="fas fa-user-graduate fa-3x"></i>
        </div>
        <h1 class="fw-bold text-primary">Gestión de Estudiantes</h1>
        <p class="lead text-muted">Seleccione una acción para continuar</p>
    </header>

    <div class="row g-4 justify-content-center">
        
        {{-- Opción 1: Ver Listado --}}
        <div class="col-12 col-md-5">
            <a href="{{ route('IrListaEstudiante') }}" class="panel-card d-block h-100 py-5">
                <div class="mb-3">
                    <i class="fas fa-list-ul fa-4x text-info"></i>
                </div>
                <h3 class="fw-bold">Directorio General</h3>
                <p class="text-muted mb-0">
                    Ver listado completo, buscar, filtrar por grados y editar datos.
                </p>
            </a>
        </div>

        {{-- Opción 2: Matricular Nuevo --}}
        <div class="col-12 col-md-5">
            <a href="{{ route('IrNuevoEstudiante') }}" class="panel-card d-block h-100 py-5">
                <div class="mb-3">
                    <i class="fas fa-user-plus fa-4x text-success"></i>
                </div>
                <h3 class="fw-bold">Matricular Nuevo</h3>
                <p class="text-muted mb-0">
                    Registrar un estudiante nuevo desde cero y asignar matrícula.
                </p>
            </a>
        </div>

    </div>

    {{-- Botón Volver --}}
    <div class="text-center mt-5">
        <a href="{{ route('IrPanel') }}" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="fas fa-arrow-left me-2"></i> Volver al Panel Principal
        </a>
    </div>

</div>
@endsection