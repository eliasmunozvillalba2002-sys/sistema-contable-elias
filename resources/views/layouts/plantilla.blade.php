<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    {{-- Título dinámico también en la pestaña del navegador --}}
    <title>@yield('titulo', $institucion->nombre_institucion ?? 'Sistema Contable')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="{{ route('IrPanel') }}">
                {{-- Aquí mostramos el Logo o el Icono por defecto --}}
                @if($institucion && $institucion->logo_path)
                    <img src="{{ asset('storage/' . $institucion->logo_path) }}" alt="Logo" height="30" class="d-inline-block align-text-top me-2">
                @else
                    <i class="fas fa-school me-2"></i>
                @endif

                {{-- 👇 AQUÍ ESTÁ EL CAMBIO PRINCIPAL 👇 --}}
                {{ $institucion->nombre_institucion ?? 'Sistema Contable' }}
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    
                    {{-- 1. Estudiantes --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('IrEstudiante*') ? 'active' : '' }}" href="{{ route('IrEstudiante') }}">
                            <i class="fas fa-user-graduate"></i> Estudiantes
                        </a>
                    </li>

                    {{-- 2. Pagos --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('pagos*') ? 'active' : '' }}" href="#" id="pagosDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-hand-holding-usd"></i> Pagos
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="pagosDropdown">
                            <li><a class="dropdown-item" href="{{ route('pagos.dashboard') }}">
                                <i class="fas fa-chart-bar"></i> Dashboard
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('pagos.index') }}">
                                <i class="fas fa-credit-card"></i> Registrar Pago
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('pagos.estudiantes-deudores') }}">
                                <i class="fas fa-exclamation-triangle"></i> Estudiantes Deudores
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('pagos.estudiantes-general') }}">
                                <i class="fas fa-users"></i> Todos los Estudiantes
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('pagos.historial') }}">
                                <i class="fas fa-history"></i> Historial de Pagos
                            </a></li>
                        </ul>
                    </li>

                    {{-- 3. Gastos --}}
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fas fa-file-invoice-dollar"></i> Gastos
                        </a>
                    </li>

                    {{-- 4. Finanzas --}}
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fas fa-book"></i> Finanzas
                        </a>
                    </li>

                    {{-- 5. Configuración --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('configuracion*') ? 'active' : '' }}" href="{{ route('configuracion.index') }}">
                            <i class="fas fa-cogs"></i> Configuración
                        </a>
                    </li>
                    
                    {{-- Volver al panel --}}
                     <li class="nav-item">
                        <a class="nav-link" href="{{ route('IrPanel') }}">
                            <i class="fas fa-home"></i> Inicio
                        </a>
                    </li>

                    <li class="nav-item ms-lg-3">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3">
                                <i class="fas fa-sign-out-alt"></i> Salir
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="contenido py-4">
        @yield('contenido')
    </main>

    <footer class="text-center text-muted p-3 mt-auto" style="background-color: #eef4ff; border-top: 1px solid #ddd;">
        <small>{{ $institucion->nombre_institucion ?? 'Sistema Contable' }} © {{ date('Y') }} - {{ $institucion->pie_pagina_recibos ?? 'Sistema de Gestión Escolar' }}</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>