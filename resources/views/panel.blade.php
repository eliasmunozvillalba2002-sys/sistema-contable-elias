@extends('layouts.plantilla')
@section('titulo', 'Panel Principal')
@section('contenido')

<div class="container">
    <header class="text-center text-primary mb-5">
        <h1 class="fw-bold">Bienvenido al Sistema de Gestión</h1>
        <p class="lead text-muted">{{ $institucion->nombre_institucion ?? 'Sistema Contable' }}</p>
    </header>

    @if(session('usuario'))
        <div class="alert alert-info text-center mb-5" style="max-width: 600px; margin: 0 auto;">
            <i class="fas fa-user-circle"></i> 
            Conectado como: <strong>{{ session('usuario') }}</strong> 
            <span class="badge bg-secondary ms-2">{{ session('rol') }}</span>
        </div>
    @endif

    {{-- CUADRÍCULA DE MÓDULOS --}}
    <div class="row g-4 justify-content-center">
        
        <div class="col-12 col-md-4 col-lg-3">
            <a href="{{ route('IrEstudiante') }}" class="panel-card d-block h-100">
                <i class="fas fa-user-graduate text-primary"></i>
                <h3 class="mt-3">Estudiantes</h3>
                <small class="text-muted">Matrículas y Listados</small>
            </a>
        </div>

        <div class="col-12 col-md-4 col-lg-3">
            <a href="{{ route('pagos.index') }}" class="panel-card d-block h-100 opacity-75">
                <i class="fas fa-hand-holding-usd text-success"></i>
                <h3 class="mt-3">Pagos</h3>
                <small class="text-muted">Recaudos y Pensiones</small>
            </a>
        </div>

        <div class="col-12 col-md-4 col-lg-3">
            <a href="#" class="panel-card d-block h-100 opacity-75">
                <i class="fas fa-file-invoice-dollar text-danger"></i>
                <h3 class="mt-3">Gastos</h3>
                <small class="text-muted">Registro de Egresos</small>
            </a>
        </div>
        
        <div class="col-12 col-md-4 col-lg-3">
            <a href="#" class="panel-card d-block h-100 opacity-75">
                <i class="fas fa-book-journal-whills text-warning"></i>
                <h3 class="mt-3">Finanzas</h3>
                <small class="text-muted">Libros y Balances</small>
            </a>
        </div>

        <div class="col-12 col-md-4 col-lg-3">
            <a href="{{ route('configuracion.index') }}" class="panel-card d-block h-100">
                <i class="fas fa-cogs text-secondary"></i>
                <h3 class="mt-3">Configuración</h3>
                <small class="text-muted">Tarifas, Grados y PUC</small>
            </a>
        </div>
        
    </div>
</div>
@endsection