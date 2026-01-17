@extends('layouts.plantilla')

@section('titulo', 'Gestión de Estudiantes')

@section('contenido')
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Estudiante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
</head>
<body>

<div class="container mt-4">
    <h2 class="text-center mb-4">Actualizar Datos del Estudiante</h2>

    <form method="POST" action="{{ route('estudiantes.actualizarDatos', $estudiante->id) }}">
        @csrf
        @method('PUT')

        <!-- Información Personal -->
        <h4 class="mb-3 border-bottom pb-2">Información Personal</h4>

        <div class="row mb-3">
            <div class="col-md-6">
                <label>Nombres</label>
                <input type="text" name="nombres" value="{{ $estudiante->nombres }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label>Apellidos</label>
                <input type="text" name="apellidos" value="{{ $estudiante->apellidos }}" class="form-control" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label>Tipo Documento</label>
                <select name="tipo_documento" class="form-select">
                    <option value="RC" {{ $estudiante->tipo_documento == 'RC' ? 'selected' : '' }}>Registro Civil</option>
                    <option value="TI" {{ $estudiante->tipo_documento == 'TI' ? 'selected' : '' }}>Tarjeta Identidad</option>
                    <option value="CC" {{ $estudiante->tipo_documento == 'CC' ? 'selected' : '' }}>Cédula</option>
                    <option value="CE" {{ $estudiante->tipo_documento == 'CE' ? 'selected' : '' }}>Cédula Extranjería</option>
                    <option value="PAS" {{ $estudiante->tipo_documento == 'PAS' ? 'selected' : '' }}>Pasaporte</option>
                </select>
            </div>

            <div class="col-md-4">
                <label>Número Documento</label>
                <input type="number" name="numero_documento" value="{{ $estudiante->numero_documento }}" class="form-control" required>
            </div>

            <div class="col-md-4">
                <label>Lugar Expedición</label>
                <input type="text" name="lugar_expedicion" value="{{ $estudiante->lugar_expedicion }}" class="form-control" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label>Fecha Expedición</label>
                <input type="date" name="fecha_expedicion" value="{{ $estudiante->fecha_expedicion }}" class="form-control">
            </div>

            <div class="col-md-4">
                <label>País Origen</label>
                <input type="text" name="pais_origen" value="{{ $estudiante->pais_origen }}" class="form-control">
            </div>

            <div class="col-md-4">
                <label>Lugar Nacimiento</label>
                <input type="text" name="lugar_nacimiento" value="{{ $estudiante->lugar_nacimiento }}" class="form-control">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label>Fecha Nacimiento</label>
                <input type="date" name="fecha_nacimiento" value="{{ $estudiante->fecha_nacimiento }}" class="form-control">
            </div>

            <div class="col-md-4">
                <label>Género</label>
                <select name="genero" class="form-select">
                    <option value="Masculino" {{ $estudiante->genero == 'Masculino' ? 'selected' : '' }}>Masculino</option>
                    <option value="Femenino" {{ $estudiante->genero == 'Femenino' ? 'selected' : '' }}>Femenino</option>
                    <option value="Otro" {{ $estudiante->genero == 'Otro' ? 'selected' : '' }}>Otro</option>
                </select>
            </div>

            <div class="col-md-4">
                <label>Tipo Sangre</label>
                <select name="tipo_sangre" class="form-select">
                    @php
                        $tipos = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];
                    @endphp
                    @foreach($tipos as $tipo)
                        <option value="{{ $tipo }}" {{ $estudiante->tipo_sangre == $tipo ? 'selected' : '' }}>{{ $tipo }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label>Dirección</label>
                <input type="text" name="direccion" value="{{ $estudiante->direccion }}" class="form-control">
            </div>

            <div class="col-md-3">
                <label>Municipio Residencia</label>
                <input type="text" name="municipio_residencia" value="{{ $estudiante->municipio_residencia }}" class="form-control">
            </div>

            <div class="col-md-3">
                <label>Estrato</label>
                <input type="number" name="estrato" value="{{ $estudiante->estrato }}" class="form-control" min="1" max="6">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label>Teléfono</label>
                <input type="text" name="telefono" value="{{ $estudiante->telefono }}" class="form-control">
            </div>

            <div class="col-md-6">
                <label>Correo</label>
                <input type="email" name="correo" value="{{ $estudiante->correo_electronico }}" class="form-control">
            </div>
        </div>

        <div class="text-center mt-4">
            <button class="btn btn-primary">Actualizar Datos</button>
        </div>

    </form>

    <div style="text-align: center;">
    <a href="{{ route('IrListaEstudiante') }}" class="volver">⬅ Volver</a>
  </div>
</div>

@endsection
