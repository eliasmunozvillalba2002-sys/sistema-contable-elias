@extends('layouts.plantilla')
@section('titulo', 'Listado de Tarifas')
@section('contenido')
<div class="container mt-5">
    <div class="row">
        <div class="col-12">
            <h2 class="text-primary mb-4">📋 Listado de Tarifas y Conceptos de Cobro</h2>
            
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <a href="{{ route('tarifas.create') }}" class="btn btn-success">➕ Nueva Tarifa</a>
                    <a href="{{ route('configuracion.index') }}" class="btn btn-secondary">⬅ Volver a Configuración</a>
                </div>
                <div class="card-body">
                    
                    @if ($tarifas->isEmpty())
                        <div class="alert alert-warning text-center">
                            No hay tarifas configuradas aún.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Concepto</th>
                                        <th>Grado / Nivel</th>
                                        <th>Monto Total Bruto</th>
                                        <th>Plan de Pagos (Cuotas)</th>
                                        <th>Cuenta Ingreso</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($tarifas as $tarifa)
                                        <tr>
                                            <td><strong>{{ $tarifa->nombre_concepto }}</strong></td>
                                            <td>
                                                @if($tarifa->grado)
                                                    {{ $tarifa->grado->programa->nombre }} - {{ $tarifa->grado->nombre }}
                                                @else
                                                    <span class="badge bg-danger">Sin Grado</span>
                                                @endif
                                            </td>
                                            <td>${{ number_format($tarifa->monto_total_bruto, 0, ',', '.') }}</td>
                                            <td>
                                                @if($tarifa->planDePagos)
                                                    {{ $tarifa->planDePagos->nombre_plantilla }}
                                                @endif
                                            </td>
                                            <td>
                                                @if ($tarifa->cuentaIngreso)
                                                    <span class="badge bg-success">{{ $tarifa->cuentaIngreso->codigo }}</span>
                                                @else
                                                    <span class="badge bg-danger">Sin Cuenta</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="#" class="btn btn-sm btn-info">Editar</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection