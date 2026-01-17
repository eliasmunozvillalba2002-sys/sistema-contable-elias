@extends('layouts.plantilla')
@section('titulo', 'Crear Nuevo Grupo')
@section('contenido')

<div class="container" style="max-width: 800px;">
    <div class="card-form-modern">
        <h2 class="form-title">👥 Crear Nuevo Grupo / Aula</h2>
        <div class="form-separator"></div>

        <form action="{{ route('grupos.store') }}" method="POST">
            @csrf

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Nombre del Grupo <span class="text-danger">*</span></label>
                    <input type="text" name="nombre" class="form-control" placeholder="Ej: 301, 10-A, Sabatino-1" required>
                    <small class="text-muted">El nombre que aparecerá en las listas.</small>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Año Lectivo <span class="text-danger">*</span></label>
                    <input type="number" name="anio_lectivo" class="form-control" value="{{ date('Y') }}" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Grado / Nivel al que pertenece <span class="text-danger">*</span></label>
                <select name="grado_id" class="form-select" required>
                    <option value="">Seleccione Grado...</option>
                    @foreach($grados as $grado)
                        <option value="{{ $grado->id }}">
                            {{ $grado->programa->nombre ?? '' }} - {{ $grado->nombre }}
                        </option>
                    @endforeach
                </select>
                @if($grados->isEmpty())
                    <div class="alert alert-warning mt-2 small">
                        ⚠️ No hay grados creados. <a href="{{ route('grados.create') }}">Crea un grado primero</a>.
                    </div>
                @endif
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4">
                <a href="{{ route('configuracion.index') }}" class="btn btn-secondary">⬅ Volver</a>
                <button type="submit" class="btn btn-save">Guardar Grupo</button>
            </div>
        </form>
    </div>
</div>
@endsection