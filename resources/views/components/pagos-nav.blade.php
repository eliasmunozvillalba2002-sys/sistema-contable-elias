<div class="mb-4">
    <div class="btn-group d-flex flex-wrap gap-2" role="group">
        <a href="{{ route('pagos.dashboard') }}" class="btn btn-outline-primary {{ request()->routeIs('pagos.dashboard') ? 'active' : '' }}">
            <i class="fas fa-chart-bar"></i> <span class="d-none d-sm-inline">Dashboard</span>
        </a>
        <a href="{{ route('pagos.index') }}" class="btn btn-outline-success {{ request()->routeIs('pagos.index') ? 'active' : '' }}">
            <i class="fas fa-credit-card"></i> <span class="d-none d-sm-inline">Registrar</span>
        </a>
        <a href="{{ route('pagos.estudiantes-deudores') }}" class="btn btn-outline-danger {{ request()->routeIs('pagos.estudiantes-deudores') ? 'active' : '' }}">
            <i class="fas fa-exclamation-triangle"></i> <span class="d-none d-sm-inline">Deudores</span>
        </a>
        <a href="{{ route('pagos.estudiantes-general') }}" class="btn btn-outline-info {{ request()->routeIs('pagos.estudiantes-general') ? 'active' : '' }}">
            <i class="fas fa-users"></i> <span class="d-none d-sm-inline">Estudiantes</span>
        </a>
        <a href="{{ route('pagos.historial') }}" class="btn btn-outline-secondary {{ request()->routeIs('pagos.historial') ? 'active' : '' }}">
            <i class="fas fa-history"></i> <span class="d-none d-sm-inline">Historial</span>
        </a>
    </div>
</div>
