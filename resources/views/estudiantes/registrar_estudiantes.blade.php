@extends('layouts.plantilla')

@section('titulo', 'Gestión de Estudiantes')

@section('contenido')

{{-- Contenedor principal centrado --}}
<div class="container" style="max-width: 1000px;">
    
    <div class="card-form-modern">
        
        <h2 class="form-title">📝 Registro y Matrícula</h2>
        <div class="form-separator"></div>

        {{-- BUSCADOR --}}
        <div class="mb-4 p-4 bg-light border rounded-3 shadow-sm">
            <label for="buscar_documento" class="form-label fw-bold text-primary">
                <i class="fas fa-search me-1"></i> Buscar Estudiante Existente
            </label>
            <div class="input-group">
                <input type="text" id="buscar_documento" class="form-control" placeholder="Ingrese N° Documento...">
                <button class="btn btn-primary" type="button" id="btn_buscar">
                    Buscar
                </button>
            </div>
        </div>
        
        {{-- ERRORES --}}
        @if ($errors->any())
            <div class="alert alert-danger shadow-sm border-0 rounded-3 mb-4">
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-exclamation-triangle me-2 fs-4"></i>
                    <span class="fw-bold">Por favor corrige los siguientes errores:</span>
                </div>
                <ul class="mb-0 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- MENSAJES --}}
        @if (session('success'))
            <div class="alert alert-success text-center fw-bold border-0 shadow-sm mb-4">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger text-center fw-bold border-0 shadow-sm mb-4">
                <i class="fas fa-times-circle me-2"></i> {{ session('error') }}
            </div>
        @endif
        
        {{-- FORMULARIO --}}
        <form action="{{ route('estudiantes.store') }}" method="POST" id="formEstudiante">
            @csrf

            {{-- 1. DATOS PERSONALES --}}
            <div class="mb-4">
                <h4 class="text-primary fw-bold mb-3 border-bottom pb-2">
                    <i class="fas fa-user me-2"></i>1. Datos Personales
                </h4>
                
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="nombres" class="form-label">Nombres <span class="text-danger">*</span></label>
                        <input type="text" id="nombres" name="nombres" class="form-control" value="{{ old('nombres') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="apellidos" class="form-label">Apellidos <span class="text-danger">*</span></label>
                        <input type="text" id="apellidos" name="apellidos" class="form-control" value="{{ old('apellidos') }}" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-3">
                        <label for="tipo_documento" class="form-label">Tipo Doc.</label>
                        <select id="tipo_documento" name="tipo_documento" class="form-select">
                            <option value="RC" {{ old('tipo_documento') == 'RC' ? 'selected' : '' }}>RC</option>
                            <option value="TI" {{ old('tipo_documento') == 'TI' ? 'selected' : '' }}>TI</option>
                            <option value="CC" {{ old('tipo_documento') == 'CC' ? 'selected' : '' }}>CC</option>
                            <option value="CE" {{ old('tipo_documento') == 'CE' ? 'selected' : '' }}>CE</option>
                            <option value="PPT" {{ old('tipo_documento') == 'PPT' ? 'selected' : '' }}>PPT</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="numero_documento" class="form-label">N° Documento <span class="text-danger">*</span></label>
                        <input type="text" id="numero_documento" name="numero_documento" class="form-control" value="{{ old('numero_documento') }}" required>
                    </div>
                    <div class="col-md-3">
                        <label for="lugar_expedicion" class="form-label">Lugar Expedición</label>
                        <input type="text" id="lugar_expedicion" name="lugar_expedicion" class="form-control" value="{{ old('lugar_expedicion') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="fecha_expedicion" class="form-label">Fecha Expedición</label>
                        <input type="date" id="fecha_expedicion" name="fecha_expedicion" class="form-control" value="{{ old('fecha_expedicion') }}">
                    </div>
                </div>
                
                <div class="row g-3 mb-3">
                    <div class="col-md-3">
                        <label for="fecha_nacimiento" class="form-label">Fecha Nacim.</label>
                        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" class="form-control" value="{{ old('fecha_nacimiento') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="lugar_nacimiento" class="form-label">Lugar Nacim.</label>
                        <input type="text" id="lugar_nacimiento" name="lugar_nacimiento" class="form-control" value="{{ old('lugar_nacimiento') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="pais_origen" class="form-label">País</label>
                        <input type="text" id="pais_origen" name="pais_origen" class="form-control" value="{{ old('pais_origen', 'Colombia') }}">
                    </div>
                     <div class="col-md-3">
                        <label for="genero" class="form-label">Género</label>
                        <select id="genero" name="genero" class="form-select">
                            <option value="Masculino" {{ old('genero') == 'Masculino' ? 'selected' : '' }}>Masculino</option>
                            <option value="Femenino" {{ old('genero') == 'Femenino' ? 'selected' : '' }}>Femenino</option>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="direccion" class="form-label">Dirección</label>
                        <input type="text" id="direccion" name="direccion" class="form-control" value="{{ old('direccion') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="municipio_residencia" class="form-label">Municipio</label>
                        <input type="text" id="municipio_residencia" name="municipio_residencia" class="form-control" value="{{ old('municipio_residencia') }}">
                    </div>
                     <div class="col-md-3">
                        <label for="estrato" class="form-label">Estrato</label>
                        <input type="number" id="estrato" name="estrato" class="form-control" min="0" max="6" value="{{ old('estrato') }}">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-3">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="tel" id="telefono" name="telefono" class="form-control" value="{{ old('telefono') }}">
                    </div>
                    <div class="col-md-6">
                        <label for="correo" class="form-label">Email</label>
                        <input type="email" id="correo" name="correo" class="form-control" value="{{ old('correo') }}">
                    </div>
                     <div class="col-md-3">
                        <label for="tipo_sangre" class="form-label">RH</label>
                        <select id="tipo_sangre" name="tipo_sangre" class="form-select">
                            <option value="">Seleccione...</option>
                            <option value="O+" {{ old('tipo_sangre') == 'O+' ? 'selected' : '' }}>O+</option>
                            <option value="O-" {{ old('tipo_sangre') == 'O-' ? 'selected' : '' }}>O-</option>
                            <option value="A+" {{ old('tipo_sangre') == 'A+' ? 'selected' : '' }}>A+</option>
                            <option value="A-" {{ old('tipo_sangre') == 'A-' ? 'selected' : '' }}>A-</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- 2. DATOS ACADÉMICOS --}}
            <div class="mb-4">
                <h4 class="text-primary fw-bold mb-3 border-bottom pb-2">
                    <i class="fas fa-graduation-cap me-2"></i>2. Datos Académicos
                </h4>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label for="fecha_matricula" class="form-label">Fecha Matrícula <span class="text-danger">*</span></label>
                        <input type="date" id="fecha_matricula" name="fecha_matricula" class="form-control" value="{{ old('fecha_matricula', date('Y-m-d')) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label for="anio_lectivo" class="form-label">Año Lectivo <span class="text-danger">*</span></label>
                        <input type="text" id="anio_lectivo" name="anio_lectivo" class="form-control" value="{{ old('anio_lectivo', date('Y')) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label for="estado" class="form-label">Estado</label>
                        <select id="estado" name="estado" class="form-select" required>
                            <option value="Matriculado" {{ old('estado') == 'Matriculado' ? 'selected' : '' }}>Matriculado</option>
                            <option value="Retirado">Retirado</option>
                            <option value="Egresado">Egresado</option>
                        </select>
                    </div>
                </div>

                {{-- Selectores Dinámicos (Fondo Azul Claro) --}}
                <div class="row g-3 mb-3 p-3 bg-light border rounded-3">
                    <div class="col-md-4">
                        <label for="programa_id" class="form-label fw-bold">1. Programa <span class="text-danger">*</span></label>
                        <select id="programa_id" name="programa_id" class="form-select" required>
                            <option value="">Seleccione Programa...</option>
                            @foreach($programas as $programa)
                                <option value="{{ $programa->id }}">{{ $programa->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="grado_id" class="form-label fw-bold">2. Grado / Nivel <span class="text-danger">*</span></label>
                        <select id="grado_id" name="grado_id" class="form-select" required disabled>
                            <option value="">(Seleccione Programa)</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="grupo_id" class="form-label fw-bold">3. Grupo / Aula <span class="text-danger">*</span></label>
                        <select id="grupo_id" name="grupo_id" class="form-select" required disabled>
                            <option value="">(Seleccione Grado)</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- 3. CONTABILIDAD --}}
            <div class="mb-5">
                <h4 class="text-success fw-bold mb-3 border-bottom pb-2">
                    <i class="fas fa-hand-holding-usd me-2"></i>3. Contabilidad
                </h4>
                
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="fw-bold text-success">Tarifa a Cobrar *</label>
                        <select name="tarifa_id" class="form-select border-success" required>
                            <option value="">-- Seleccione Tarifa --</option>
                            @foreach($tarifas as $t)
                                <option value="{{ $t->id }}">
                                    {{ $t->nombre_concepto }} (${{ number_format($t->monto_base, 0) }})
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Esto generará la deuda automáticamente.</small>
                    </div>

                    <div class="col-md-6">
                        <label for="descuento_fijo_porcentaje" class="form-label fw-bold">Beca / Descuento Fijo (%)</label>
                        <div class="input-group">
                            <input type="number" id="descuento_fijo_porcentaje" name="descuento_fijo_porcentaje" class="form-control" value="{{ old('descuento_fijo_porcentaje', 0) }}" min="0" max="100" required>
                            <span class="input-group-text">%</span>
                        </div>
                        <small class="text-muted">Se aplicará este descuento a todas las cuotas generadas.</small>
                    </div>
                </div>
            </div>

            {{-- BOTONES --}}
            <div class="d-grid gap-2 d-md-flex justify-content-md-center mb-3">
                <a href="{{ route('IrEstudiante') }}" class="btn btn-secondary btn-lg px-4 me-md-2">Cancelar</a>
                <button type="submit" class="btn btn-success btn-lg px-5 fw-bold">
                    <i class="fas fa-save me-2"></i> Guardar y Matricular
                </button>
            </div>

        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const btnBuscar = document.getElementById('btn_buscar');
    const inputBuscar = document.getElementById('buscar_documento');
    const formEstudiante = document.getElementById('formEstudiante');
    
    // --- BUSCAR ESTUDIANTE ---
    const buscarEstudiante = () => {
        const documento = inputBuscar.value;
        if (!documento) return;
        
        fetch(`{{ route('estudiantes.buscar') }}?numero_documento=${documento}`)
            .then(response => response.json())
            .then(data => {
                if (data.found) {
                    alert('¡Estudiante encontrado! Se cargarán sus datos.');
                    Object.keys(data.data).forEach(key => {
                        const element = document.getElementById(key);
                        if (element) element.value = data.data[key];
                    });
                    if (data.data.correo_electronico && document.getElementById('correo')) {
                        document.getElementById('correo').value = data.data.correo_electronico;
                    }
                } else {
                    alert('Estudiante no encontrado. Puede crearlo ahora.');
                    formEstudiante.reset();
                    document.getElementById('numero_documento').value = documento;
                }
            })
            .catch(error => console.error('Error en fetch buscar:', error));
    };

    btnBuscar.addEventListener('click', buscarEstudiante);
    inputBuscar.addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault(); 
            buscarEstudiante();
        }
    });

    // --- SELECTORES DINÁMICOS ---
    const programaSelect = document.getElementById('programa_id');
    const gradoSelect = document.getElementById('grado_id');
    const grupoSelect = document.getElementById('grupo_id');
    const anioLectivoInput = document.getElementById('anio_lectivo');

    const limpiarSelect = (select) => {
        select.innerHTML = `<option value="">(Seleccione${select.id === 'grado_id' ? ' Programa' : ' Grado y Año'})</option>`;
        select.disabled = true;
    };

    // Cambio de Programa
    programaSelect.addEventListener('change', function () {
        const programaId = this.value;
        limpiarSelect(gradoSelect);
        limpiarSelect(grupoSelect);

        if (!programaId) return;

        fetch(`{{ route('api.grados') }}?programa_id=${programaId}`)
            .then(response => response.json())
            .then(data => {
                gradoSelect.innerHTML = '<option value="">Seleccione Grado...</option>';
                data.forEach(grado => {
                    gradoSelect.innerHTML += `<option value="${grado.id}">${grado.nombre}</option>`;
                });
                gradoSelect.disabled = false;
            });
    });

    // Cambio de Grado o Año
    const cargarGrupos = () => {
        const gradoId = gradoSelect.value;
        const anioLectivo = anioLectivoInput.value;
        
        limpiarSelect(grupoSelect);

        if (!gradoId || !anioLectivo) return;

        fetch(`{{ route('api.grupos') }}?grado_id=${gradoId}&anio_lectivo=${anioLectivo}`)
            .then(response => response.json())
            .then(data => {
                if (data.length === 0) {
                     grupoSelect.innerHTML = '<option value="">(No hay grupos creados)</option>';
                     return;
                }
                grupoSelect.innerHTML = '<option value="">Seleccione Grupo...</option>';
                data.forEach(grupo => {
                    grupoSelect.innerHTML += `<option value="${grupo.id}">${grupo.nombre}</option>`;
                });
                grupoSelect.disabled = false;
            });
    };

    gradoSelect.addEventListener('change', cargarGrupos);
    anioLectivoInput.addEventListener('change', cargarGrupos);
});
</script>
@endsection