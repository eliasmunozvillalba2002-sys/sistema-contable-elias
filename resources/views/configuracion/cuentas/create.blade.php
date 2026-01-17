@extends('layouts.plantilla')
@section('titulo', 'Crear Cuenta Contable')
@section('contenido')

{{-- Usamos la clase CSS global 'card-form-modern' --}}
<div class="card-form-modern">
    <h2 class="form-title">➕ Crear Nueva Cuenta Contable (PUC)</h2>
    <div class="form-separator"></div>

    <form action="{{ route('cuentas.store') }}" method="POST">
        @csrf

        <div class="row mb-3">
            <div class="col-md-4">
                <label for="codigo" class="form-label">Código</label>
                <input type="text" id="codigo" name="codigo" class="form-control" placeholder="Ej: 417005" value="{{ old('codigo') }}" required>
                @error('codigo') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-8">
                <label for="nombre" class="form-label">Nombre de la Cuenta</label>
                <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Ej: Pensión Colegio" value="{{ old('nombre') }}" required>
                @error('nombre') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="tipo_cuenta" class="form-label">Clase de Cuenta</label>
                <select id="tipo_cuenta" name="tipo_cuenta" class="form-select" required>
                    {{-- Estas variables SÍ las envía el PlanCuentaController --}}
                    @foreach($tiposCuenta as $tipo)
                    <option value="{{ $tipo }}" {{ old('tipo_cuenta') == $tipo ? 'selected' : '' }}>{{ $tipo }}</option>
                    @endforeach
                </select>
                @error('tipo_cuenta') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="naturaleza" class="form-label">Naturaleza</label>
                <select id="naturaleza" name="naturaleza" class="form-select" required>
                    @foreach($naturalezas as $nat)
                    <option value="{{ $nat }}" {{ old('naturaleza') == $nat ? 'selected' : '' }}>{{ $nat }}</option>
                    @endforeach
                </select>
                @error('naturaleza') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <div class="form-check">
                {{-- (El name es 'es_auxiliar', el value es '1') --}}
                <input class="form-check-input" type="hidden" name="es_auxiliar" value="0">
                <input class="form-check-input" type="checkbox" name="es_auxiliar" value="1" id="es_auxiliar" {{ old('es_auxiliar', 1) ? 'checked' : '' }}>
                <label class="form-check-label" for="es_auxiliar">
                    Es Auxiliar (Permite registrar movimientos)
                </label>
            </div>
            @error('es_auxiliar') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="mt-4 d-flex justify-content-between align-items-center">
            <a href="{{ route('cuentas.index') }}" class="btn-back">⬅ Volver al PUC</a>
            <button type="submit" class="btn-save">Guardar Cuenta</button>
        </div>
    </form>
</div>
@endsection