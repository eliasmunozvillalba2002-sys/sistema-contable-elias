@extends('layouts.plantilla')
@section('titulo', 'Crear Nueva Tarifa')
@section('contenido')

<div class="container d-flex justify-content-center py-5">
    <div class="card shadow-lg border-0" style="width: 100%; max-width: 800px; border-radius: 15px;">
        
        {{-- Encabezado --}}
        <div class="card-header bg-primary text-white text-center py-3" style="border-radius: 15px 15px 0 0;">
            <h3 class="mb-0 fw-bold"><i class="fas fa-tags me-2"></i>Nueva Tarifa de Cobro</h3>
        </div>

        <div class="card-body p-5">

            {{-- Mensajes de Error --}}
            @if ($errors->any())
                <div class="alert alert-danger rounded-3 mb-4">
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('tarifas.store') }}" method="POST">
                @csrf

                {{-- SECCIÓN 1: DATOS ACADÉMICOS --}}
                <h5 class="text-secondary border-bottom pb-2 mb-4">1. ¿A quién se le cobra?</h5>
                
                <div class="mb-4">
                    <label class="form-label fw-bold">Grado / Nivel Académico</label>
                    <select name="grado_id" class="form-select form-select-lg" required>
                        <option value="">-- Seleccione Grado --</option>
                        @foreach($grados as $grado)
                            <option value="{{ $grado->id }}" {{ old('grado_id') == $grado->id ? 'selected' : '' }}>
                                {{ $grado->programa->nombre ?? 'General' }} - {{ $grado->nombre }}
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text">Selecciona el grado al que pertenece esta tarifa (Ej: Pensión Grado 11).</div>
                </div>

                {{-- SECCIÓN 2: DETALLES DEL COBRO --}}
                <h5 class="text-secondary border-bottom pb-2 mb-4 mt-5">2. Detalles del Dinero</h5>

                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-bold">Nombre del Concepto</label>
                        <input type="text" name="nombre_concepto" class="form-control form-control-lg" 
                               placeholder="Ej: Pensión Anual 2025" value="{{ old('nombre_concepto') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold text-success">Valor Total ($)</label>
                        <input type="number" name="monto_total_bruto" class="form-control form-control-lg border-success" 
                               placeholder="Ej: 1200000" value="{{ old('monto_total_bruto') }}" required>
                    </div>
                </div>

                <div class="mt-4">
                    <label class="form-label fw-bold">Plan de Pagos (¿Cómo se divide el cobro?)</label>
                    <select name="plan_de_pagos_id" class="form-select form-select-lg" required>
                        <option value="">-- Seleccione Plan --</option>
                        @foreach($planesDePago as $plan)
                            <option value="{{ $plan->id }}" {{ old('plan_de_pagos_id') == $plan->id ? 'selected' : '' }}>
                                📄 {{ $plan->nombre_plantilla }}
                            </option>
                        @endforeach
                    </select>
                    @if($planesDePago->isEmpty())
                        <div class="alert alert-warning mt-2 small">
                            ⚠️ No hay planes creados. <a href="{{ route('planes.index') }}">Crea un Plan de Pagos aquí</a>.
                        </div>
                    @endif
                </div>

                {{-- SECCIÓN 3: CONTABILIDAD --}}
                <h5 class="text-secondary border-bottom pb-2 mb-4 mt-5">3. Contabilidad</h5>

                <div class="mb-4">
                    <label class="form-label fw-bold">Cuenta de Ingreso (PUC)</label>
                    <select name="cuenta_ingreso_id" class="form-select" required>
                        <option value="">-- Seleccione Cuenta --</option>
                        @foreach($cuentasIngreso as $cuenta)
                            <option value="{{ $cuenta->id }}" {{ old('cuenta_ingreso_id') == $cuenta->id ? 'selected' : '' }}>
                                {{ $cuenta->codigo }} - {{ $cuenta->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- BOTONES --}}
                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-5">
                    <a href="{{ route('tarifas.create') }}" class="btn btn-secondary btn-lg px-4 me-md-2">Cancelar</a>
                    <button type="submit" class="btn btn-primary btn-lg px-5 fw-bold">
                        <i class="fas fa-save me-2"></i> Guardar Tarifa
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection