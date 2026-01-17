@extends('layouts.plantilla')
@section('titulo', 'Actualizar Matrícula')
@section('contenido')

<div class="container" style="max-width: 900px;">
    
    <div class="card-form-modern">
        
        <h2 class="form-title">🎓 Actualizar Matrícula</h2>
        <div class="text-center mb-4">
            <h5 class="text-muted">Estudiante: <span class="text-dark fw-bold">{{ $estudiante->nombres }} {{ $estudiante->apellidos }}</span></h5>
            <small class="text-muted">Documento: {{ $estudiante->numero_documento }}</small>
        </div>
        <div class="form-separator"></div>

        <form action="{{ route('estudiantes.actualizarMatricula', $estudiante->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Fecha Matrícula</label>
                    <input type="date" name="fecha_matricula" class="form-control" 
                           value="{{ old('fecha_matricula', $matricula->fecha_matricula ?? date('Y-m-d')) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Año Lectivo</label>
                    <input type="number" id="anio_lectivo" name="anio_lectivo" class="form-control" 
                           value="{{ old('anio_lectivo', $matricula->anio_lectivo ?? date('Y')) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Estado Actual</label>
                    <select name="estado" class="form-select bg-light border-primary text-primary fw-bold">
                        <option value="Matriculado" {{ ($matricula->estado ?? '') == 'Matriculado' ? 'selected' : '' }}>Matriculado</option>
                        <option value="Retirado" {{ ($matricula->estado ?? '') == 'Retirado' ? 'selected' : '' }}>Retirado</option>
                        <option value="Egresado" {{ ($matricula->estado ?? '') == 'Egresado' ? 'selected' : '' }}>Egresado</option>
                    </select>
                </div>
            </div>

            {{-- SECCIÓN ACADÉMICA DINÁMICA --}}
            <div class="p-4 bg-light border rounded-3 mb-4">
                <h5 class="text-primary mb-3"><i class="fas fa-layer-group"></i> Ubicación Académica</h5>
                
                <div class="row g-3">
                    {{-- 1. PROGRAMA --}}
                    <div class="col-md-4">
                        <label class="form-label fw-bold">1. Programa</label>
                        <select id="programa_id" name="programa_id" class="form-select" required>
                            <option value="">Seleccione...</option>
                            @foreach($programas as $prog)
                                <option value="{{ $prog->id }}" 
                                    {{-- Pre-seleccionar si la matrícula actual tiene este programa (a través del grado) --}}
                                    {{ (isset($matricula->grado) && $matricula->grado->programa_id == $prog->id) ? 'selected' : '' }}>
                                    {{ $prog->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 2. GRADO (Se carga vía AJAX) --}}
                    <div class="col-md-4">
                        <label class="form-label fw-bold">2. Grado / Ciclo</label>
                        <select id="grado_id" name="grado_id" class="form-select" required>
                            {{-- Si ya hay matrícula, mostramos el grado actual como opción inicial --}}
                            @if(isset($matricula->grado))
                                <option value="{{ $matricula->grado_id }}" selected>{{ $matricula->grado->nombre }}</option>
                            @else
                                <option value="">(Seleccione Programa)</option>
                            @endif
                        </select>
                    </div>

                    {{-- 3. GRUPO (Se carga vía AJAX) --}}
                    <div class="col-md-4">
                        <label class="form-label fw-bold">3. Grupo / Aula</label>
                        <select id="grupo_id" name="grupo_id" class="form-select" required>
                             @if(isset($matricula->grupo))
                                <option value="{{ $matricula->grupo_id }}" selected>{{ $matricula->grupo->nombre }}</option>
                            @else
                                <option value="">(Seleccione Grado)</option>
                            @endif
                        </select>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4">
                <a href="{{ route('IrListaEstudiante') }}" class="btn btn-secondary px-4">
                    <i class="fas fa-arrow-left"></i> Cancelar
                </a>
                <button type="submit" class="btn btn-warning px-5 fw-bold">
                    <i class="fas fa-sync-alt"></i> Actualizar Cambios
                </button>
            </div>
        </form>
    </div>
</div>

{{-- JAVASCRIPT PARA LOS SELECTS DINÁMICOS --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    
    const programaSelect = document.getElementById('programa_id');
    const gradoSelect = document.getElementById('grado_id');
    const grupoSelect = document.getElementById('grupo_id');
    const anioInput = document.getElementById('anio_lectivo');

    // Variables para mantener la selección actual al cargar (si existe)
    let gradoActual = "{{ $matricula->grado_id ?? '' }}";
    let grupoActual = "{{ $matricula->grupo_id ?? '' }}";

    // 1. Cargar Grados al cambiar Programa
    programaSelect.addEventListener('change', function() {
        cargarGrados(this.value);
    });

    // 2. Cargar Grupos al cambiar Grado o Año
    gradoSelect.addEventListener('change', function() {
        cargarGrupos(this.value, anioInput.value);
    });
    
    anioInput.addEventListener('change', function() {
        if(gradoSelect.value) cargarGrupos(gradoSelect.value, this.value);
    });

    // Función: Cargar Grados
    function cargarGrados(programaId) {
        gradoSelect.innerHTML = '<option value="">Cargando...</option>';
        grupoSelect.innerHTML = '<option value="">(Espere...)</option>';
        
        if(!programaId) {
            gradoSelect.innerHTML = '<option value="">(Seleccione Programa)</option>';
            return;
        }

        fetch(`{{ route('api.grados') }}?programa_id=${programaId}`)
            .then(res => res.json())
            .then(data => {
                gradoSelect.innerHTML = '<option value="">Seleccione Grado...</option>';
                data.forEach(g => {
                    let selected = (g.id == gradoActual) ? 'selected' : '';
                    gradoSelect.innerHTML += `<option value="${g.id}" ${selected}>${g.nombre}</option>`;
                });
                // Si acabamos de cargar y hay un grado seleccionado, cargamos sus grupos
                if(gradoActual) cargarGrupos(gradoActual, anioInput.value);
                gradoActual = ''; // Limpiamos para futuros cambios manuales
            });
    }

    // Función: Cargar Grupos
    function cargarGrupos(gradoId, anio) {
        grupoSelect.innerHTML = '<option value="">Cargando...</option>';

        if(!gradoId) return;

        fetch(`{{ route('api.grupos') }}?grado_id=${gradoId}&anio_lectivo=${anio}`)
            .then(res => res.json())
            .then(data => {
                if(data.length === 0) {
                    grupoSelect.innerHTML = '<option value="">(No hay grupos)</option>';
                } else {
                    grupoSelect.innerHTML = '<option value="">Seleccione Grupo...</option>';
                    data.forEach(gr => {
                        let selected = (gr.id == grupoActual) ? 'selected' : '';
                        grupoSelect.innerHTML += `<option value="${gr.id}" ${selected}>${gr.nombre}</option>`;
                    });
                }
                grupoActual = ''; // Limpiamos
            });
    }

    // --- Inicialización Automática ---
    // Si al entrar ya hay un programa seleccionado (edición), disparar la carga en cascada
    if(programaSelect.value) {
        cargarGrados(programaSelect.value);
    }
});
</script>

@endsection