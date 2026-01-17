@extends('layouts.plantilla')
@section('titulo', 'Detalles del Plan de Pago')
@section('contenido')
<div class="container mt-5">

    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if (session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

    <div class="row">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h4 class="h5">Añadir Cuota a: <br><strong>{{ $plan->nombre_plantilla }}</strong></h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('planes.storeDetalle') }}" method="POST">
                        @csrf
                        <input type="hidden" name="plan_de_pagos_id" value="{{ $plan->id }}">
                        
                        <div class="mb-2">
                            <label class="form-label">Nombre de la Cuota</label>
                            <input type="text" name="nombre_cuota" class="form-control" placeholder="Ej: Febrero, Corte 1, Cuota Matrícula" required>
                        </div>

                        <div class="mb-2">
                            <label class="form-label">Porcentaje del Total (%)</label>
                            <input type="number" name="porcentaje_del_total" class="form-control" step="0.01" min="0.01" max="100" placeholder="Ej: 10 (para 10%) o 25 (para 25%)" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-6">
                                <label class="form-label">Mes Vencimiento</label>
                                <input type="number" name="mes_vencimiento" class="form-control" min="1" max="12" placeholder="Ej: 2 (Febrero)" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Día Vencimiento</label>
                                <input type="number" name="dia_vencimiento" class="form-control" min="1" max="31" placeholder="Ej: 10" required>
                            </div>
                        </div>
                        
                        <hr>
                        <button type="submit" class="btn btn-success w-100">➕ Añadir Cuota</button>
                    </form>
                </div>
            </div>
            <a href="{{ route('planes.index') }}" class="btn btn-secondary mt-3">⬅ Volver a Plantillas</a>
        </div>

        <div class="col-md-7">
            <h3 class="text-primary">Cuotas Actuales de la Plantilla</h3>
            @php
                $totalPorcentaje = $plan->detalles->sum('porcentaje_del_total');
            @endphp
            
            @if($totalPorcentaje > 0)
            <div class="progress mb-3" style="height: 25px;">
                <div class="progress-bar {{ $totalPorcentaje > 100 ? 'bg-danger' : 'bg-success' }}" role="progressbar" style="width: {{ $totalPorcentaje }}%;" aria-valuenow="{{ $totalPorcentaje }}" aria-valuemin="0" aria-valuemax="100">
                    <strong>Total: {{ $totalPorcentaje }}%</strong>
                </div>
            </div>
            @if($totalPorcentaje > 100)
                <div class="alert alert-danger">¡Atención! La suma de porcentajes supera el 100%.</div>
            @elseif($totalPorcentaje == 100)
                <div class="alert alert-success">¡Plantilla completada! (100%)</div>
            @endif
            @endif

            <table class="table table-striped table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Nombre Cuota</th>
                        <th>% del Total</th>
                        <th>Vencimiento</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($plan->detalles as $detalle)
                    <tr>
                        <td>{{ $detalle->nombre_cuota }}</td>
                        <td>{{ $detalle->porcentaje_del_total }}%</td>
                        <td>{{ $detalle->dia_vencimiento }} / {{ $detalle->mes_vencimiento }}</td>
                        <td><a href="#" class="btn btn-sm btn-danger">X</a></td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center">Aún no hay cuotas en esta plantilla.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection