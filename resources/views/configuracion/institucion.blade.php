@extends('layouts.plantilla')

@section('titulo', 'Configuración - Institución')

@section('contenido')
<div class="container" style="max-width:900px;">
    <div class="card-form-modern">
        <h3 class="form-title">Datos Institucionales</h3>
        <div class="form-separator"></div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('configuracion.institucion.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nombre Institución</label>
                <input type="text" name="nombre_institucion" class="form-control" value="{{ old('nombre_institucion', $institucion->nombre_institucion ?? '') }}" required>
            </div>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">NIT</label>
                    <input type="text" name="nit" class="form-control" value="{{ old('nit', $institucion->nit ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Teléfono</label>
                    <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $institucion->telefono ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $institucion->email ?? '') }}">
                </div>
            </div>

            <div class="mb-3 mt-3">
                <label class="form-label">Dirección</label>
                <input type="text" name="direccion" class="form-control" value="{{ old('direccion', $institucion->direccion ?? '') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Resolución de Aprobación</label>
                <input type="text" name="resolucion_aprobacion" class="form-control" value="{{ old('resolucion_aprobacion', $institucion->resolucion_aprobacion ?? '') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Pie de página (recibos)</label>
                <textarea name="pie_pagina_recibos" class="form-control" rows="3">{{ old('pie_pagina_recibos', $institucion->pie_pagina_recibos ?? '') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Logo (opcional)</label>
                @if(!empty($institucion->logo_path))
                    <div class="mb-2">
                        <img src="{{ asset('storage/'.$institucion->logo_path) }}" alt="Logo" style="max-height:80px;">
                    </div>
                @endif
                <input type="file" name="logo" class="form-control">
            </div>

            <div class="d-flex justify-content-end">
                <a href="{{ route('configuracion.index') }}" class="btn btn-secondary me-2">Volver</a>
                <button class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>
@endsection
