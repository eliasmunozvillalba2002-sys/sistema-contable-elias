@extends('layouts.plantilla')

@section('titulo', 'Plan de Cuentas')

@section('contenido')
<div class="container mt-5">
    <div class="row">
        <div class="col-12">
            <h2 class="text-info mb-4">📊 Plan de Cuentas Contables</h2>
            
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <a href="{{ route('cuentas.create') }}" class="btn btn-info">➕ Crear Cuenta</a>
                    <a href="{{ route('configuracion.index') }}" class="btn btn-secondary">⬅ Volver a Configuración</a>
                </div>
                <div class="card-body">
                    
                    @if ($cuentas->isEmpty())
                        <div class="alert alert-warning text-center">
                            Aún no hay cuentas en el Plan.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Código</th>
                                        <th>Nombre</th>
                                        <th>Clase</th>
                                        <th>Naturaleza</th>
                                        <th>Auxiliar</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cuentas as $cuenta)
                                        <tr>
                                            <td>**{{ $cuenta->codigo }}**</td>
                                            <td>{{ $cuenta->nombre }}</td>
                                            <td><span class="badge bg-primary">{{ $cuenta->tipo_cuenta }}</span></td>
                                            <td><span class="badge {{ $cuenta->naturaleza == 'Debito' ? 'bg-danger' : 'bg-success' }}">{{ $cuenta->naturaleza }}</span></td>
                                            <td>
                                                <i class="fas {{ $cuenta->es_auxiliar ? 'fa-check-circle text-success' : 'fa-times-circle text-danger' }}"></i>
                                            </td>
                                            <td>
                                                <a href="#" class="btn btn-sm btn-outline-info">Editar</a>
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