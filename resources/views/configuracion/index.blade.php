@extends('layouts.plantilla')
@section('titulo', 'Configuración General')
@section('contenido')

<div class="container">
    
    {{-- Encabezado --}}
    <header class="text-center mb-5">
        <h1 class="fw-bold text-primary">⚙️ Configuración del Sistema</h1>
        <p class="text-muted">Administre la jerarquía académica, financiera y contable.</p>
    </header>

    {{-- Mensajes de éxito --}}
    @if (session('success'))
        <div class="alert alert-success text-center mb-4 shadow-sm border-0">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        </div>
    @endif

    {{-- GRID DE OPCIONES (Usamos las clases de tu app.css + Bootstrap) --}}
    <div class="row g-4 justify-content-center">

        <div class="col-12 col-md-4 col-lg-3">
            <a href="{{ route('programas.index') }}" class="panel-card d-block h-100 text-decoration-none">
                <div class="mb-3 text-primary">
                    <i class="fas fa-university fa-3x"></i>
                </div>
                <h3 class="h5 fw-bold text-dark">Programas</h3>
                <small class="text-muted">Crear "Bachillerato", "Técnico", etc.</small>
            </a>
        </div>
        
        <div class="col-12 col-md-4 col-lg-3">
            <a href="{{ route('grados.index') }}" class="panel-card d-block h-100 text-decoration-none">
                <div class="mb-3 text-info">
                    <i class="fas fa-layer-group fa-3x"></i>
                </div>
                <h3 class="h5 fw-bold text-dark">Grados</h3>
                <small class="text-muted">Crear "Ciclo 3", "Semestre 1", etc.</small>
            </a>
        </div>

        <div class="col-12 col-md-4 col-lg-3">
            <a href="{{ route('grupos.index') }}" class="panel-card d-block h-100 text-decoration-none">
                <div class="mb-3 text-warning">
                    <i class="fas fa-users fa-3x"></i>
                </div>
                <h3 class="h5 fw-bold text-dark">Grupos / Aulas</h3>
                <small class="text-muted">Crear "301", "Sabatino A", etc.</small>
            </a>
        </div>
        
        <div class="col-12 col-md-4 col-lg-3">
            <a href="{{ route('planes.index') }}" class="panel-card d-block h-100 text-decoration-none">
                <div class="mb-3 text-secondary">
                    <i class="fas fa-calendar-alt fa-3x"></i>
                </div>
                <h3 class="h5 fw-bold text-dark">Planes de Pago</h3>
                <small class="text-muted">Plantillas de cuotas (10 meses, etc).</small>
            </a>
        </div>

        <div class="col-12 col-md-4 col-lg-3">
            <a href="{{ route('tarifas.index') }}" class="panel-card d-block h-100 text-decoration-none">
                <div class="mb-3 text-success">
                    <i class="fas fa-tags fa-3x"></i>
                </div>
                <h3 class="h5 fw-bold text-dark">Tarifas</h3>
                <small class="text-muted">Precios de Matrículas y Pensiones.</small>
            </a>
        </div>

        <div class="col-12 col-md-4 col-lg-3">
            <a href="{{ route('cuentas.index') }}" class="panel-card d-block h-100 text-decoration-none">
                <div class="mb-3 text-dark">
                    <i class="fas fa-book-journal-whills fa-3x"></i>
                </div>
                <h3 class="h5 fw-bold text-dark">Plan de Cuentas</h3>
                <small class="text-muted">Cuentas Contables (PUC).</small>
            </a>
        </div>

    </div>

    {{-- Formulario Institución insertado aquí (siempre visible) --}}
    <div class="row mt-4">
        <div class="col-12">
            @include('configuracion._institucion_form')
        </div>
    </div>

    {{-- Botón Volver --}}
    <div class="text-center mt-4">
        <a href="{{ route('IrPanel') }}" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="fas fa-arrow-left me-2"></i> Volver al Panel Principal
        </a>
    </div>

</div>
@endsection