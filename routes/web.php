<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioControlador;
use App\Http\Controllers\EstudianteControlador;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\PlanCuentaController;
use App\Http\Controllers\PagosController;

/*
|--------------------------------------------------------------------------
| Rutas Web Principales
|--------------------------------------------------------------------------
*/

// =================================================================
// 1. AUTENTICACIÓN Y PANEL PRINCIPAL
// =================================================================
Route::get('/', [UsuarioControlador::class, 'abrirInterfaxLogin'])->name('login');
Route::post('/login', [UsuarioControlador::class, 'validarLogin'])->name('validarLogin');
Route::get('/Panel', [UsuarioControlador::class, 'abrirInterfaxPanel'])->name('IrPanel');


// =================================================================
// 2. MÓDULO DE ESTUDIANTES
// =================================================================

// --- Vistas Principales ---
Route::get('/Estudiantes', [EstudianteControlador::class, 'abrirInterfaxEstudiante'])
    ->name('IrEstudiante'); // Menú principal
Route::get('/ListaEstudiantes', [EstudianteControlador::class, 'abrirInterfaxListaEstudiante'])
    ->name('IrListaEstudiante'); // Listado con tabla
Route::get('/NuevoEstudiantes', [EstudianteControlador::class, 'abrirInterfaxNuevoEstudiante'])
    ->name('IrNuevoEstudiante'); // Formulario de registro

// --- Procesos CRUD (Crear, Guardar, Editar, Eliminar) ---
// Nota: Apuntamos a 'abrirInterfaxNuevoEstudiante' porque es tu método para mostrar el formulario
Route::get('/estudiantes/registrar', [EstudianteControlador::class, 'abrirInterfaxNuevoEstudiante'])
    ->name('estudiantes.create'); 
Route::post('/estudiantes/store', [EstudianteControlador::class, 'store'])
    ->name('estudiantes.store');

Route::get('/estudiantes/{id}', [EstudianteControlador::class, 'show'])
    ->name('estudiantes.show');
Route::get('/estudiantes/{id}/editar-datos', [EstudianteControlador::class, 'editarDatos'])
    ->name('estudiantes.editarDatos');
Route::put('/estudiantes/{id}/actualizar', [EstudianteControlador::class, 'actualizarDatos'])
    ->name('estudiantes.actualizarDatos');
Route::delete('/estudiantes/{id}', [EstudianteControlador::class, 'eliminar'])
    ->name('estudiantes.eliminar');

// --- Gestión de Matrícula (Editar/Actualizar) ---
Route::get('/estudiantes/{estudiante_id}/editar-matricula', [EstudianteControlador::class, 'editarMatricula'])
    ->name('estudiantes.editarMatricula');
Route::put('/estudiantes/{estudiante_id}/actualizar-matricula', [EstudianteControlador::class, 'actualizarMatricula'])
    ->name('estudiantes.actualizarMatricula');

// --- Rutas AJAX (Para los selectores dinámicos en el formulario) ---
// --- Rutas para Estudiantes ---
Route::get('/estudiantes/buscar', [EstudianteControlador::class, 'buscar'])->name('estudiantes.buscar'); 
Route::get('/api/grados-por-programa', [EstudianteControlador::class, 'getGradosPorPrograma'])->name('api.grados');
Route::get('/api/grupos-por-grado', [EstudianteControlador::class, 'getGruposPorGrado'])->name('api.grupos');
// Ruta para ver el Historial Académico
Route::get('/estudiantes/{id}/historial', [EstudianteControlador::class, 'verHistorial'])
    ->name('estudiantes.historial');


// =================================================================
// 3. MÓDULO DE CONFIGURACIÓN
// =================================================================

// Agrupamos todas las rutas de configuración bajo middleware de autenticación
// Usamos `session.auth` porque la app maneja sesión personalizada en `UsuarioControlador`
Route::middleware('session.auth')->group(function () {

    // Vista principal (Menú de iconos)
    Route::get('/configuracion', [ConfiguracionController::class, 'index'])
        ->name('configuracion.index');

    // Rutas para editar los datos institucionales (solo una fila esperada)
    Route::get('/configuracion/institucion', [ConfiguracionController::class, 'editInstitucion'])
        ->name('configuracion.institucion.edit');
    Route::put('/configuracion/institucion', [ConfiguracionController::class, 'updateInstitucion'])
        ->name('configuracion.institucion.update');

    // --- A. Programas Académicos ---
    Route::get('/configuracion/programas', [ConfiguracionController::class, 'indexProgramas'])
        ->name('programas.index');
    Route::get('/configuracion/programas/crear', [ConfiguracionController::class, 'createPrograma'])
        ->name('programas.create');
    Route::post('/configuracion/programas', [ConfiguracionController::class, 'storePrograma'])
        ->name('programas.store');
    // Editar programa
    Route::get('/configuracion/programas/{id}/editar', [ConfiguracionController::class, 'editPrograma'])
        ->name('programas.edit');
    Route::put('/configuracion/programas/{id}', [ConfiguracionController::class, 'updatePrograma'])
        ->name('programas.update');
    Route::delete('/configuracion/programas/{id}', [ConfiguracionController::class, 'destroyPrograma'])
        ->name('programas.destroy');

    // --- B. Grados / Niveles ---
    Route::get('/configuracion/grados', [ConfiguracionController::class, 'indexGrados'])
        ->name('grados.index');
    Route::get('/configuracion/grados/crear', [ConfiguracionController::class, 'createGrado'])
        ->name('grados.create');
    Route::post('/configuracion/grados', [ConfiguracionController::class, 'storeGrado'])
        ->name('grados.store');
    // Editar / Actualizar / Eliminar Grados
    Route::get('/configuracion/grados/{id}/editar', [ConfiguracionController::class, 'editGrado'])
        ->name('grados.edit');
    Route::put('/configuracion/grados/{id}', [ConfiguracionController::class, 'updateGrado'])
        ->name('grados.update');
    Route::delete('/configuracion/grados/{id}', [ConfiguracionController::class, 'destroyGrado'])
        ->name('grados.destroy');

    // --- C. Grupos / Aulas ---
    Route::get('/configuracion/grupos', [ConfiguracionController::class, 'indexGrupos'])
        ->name('grupos.index');
    Route::get('/configuracion/grupos/crear', [ConfiguracionController::class, 'createGrupo'])
        ->name('grupos.create');
    Route::post('/configuracion/grupos', [ConfiguracionController::class, 'storeGrupo'])
        ->name('grupos.store');
    // Editar / Actualizar / Eliminar Grupos
    Route::get('/configuracion/grupos/{id}/editar', [ConfiguracionController::class, 'editGrupo'])
        ->name('grupos.edit');
    Route::put('/configuracion/grupos/{id}', [ConfiguracionController::class, 'updateGrupo'])
        ->name('grupos.update');
    Route::delete('/configuracion/grupos/{id}', [ConfiguracionController::class, 'destroyGrupo'])
        ->name('grupos.destroy');

    // --- D. Planes de Pago (Plantillas) ---
    Route::get('/configuracion/planes-pago', [ConfiguracionController::class, 'indexPlanesDePago'])
        ->name('planes.index');
    Route::get('/configuracion/planes-pago/crear', [ConfiguracionController::class, 'createPlanDePagos'])
        ->name('planes.create');
    Route::post('/configuracion/planes-pago', [ConfiguracionController::class, 'storePlanDePagos'])
        ->name('planes.store');
    // Detalles (Cuotas del plan)
    Route::get('/configuracion/planes-pago/{id}/detalles', [ConfiguracionController::class, 'showPlanDePagosDetalles'])
        ->name('planes.showDetalles');
    Route::post('/configuracion/planes-pago/detalles', [ConfiguracionController::class, 'storePlanDePagosDetalle'])
        ->name('planes.storeDetalle');

    // --- E. Tarifas (Conceptos de Cobro) ---
    Route::get('/configuracion/tarifas', [ConfiguracionController::class, 'indexTarifa'])
        ->name('tarifas.index');
    Route::get('/configuracion/tarifas/crear', [ConfiguracionController::class, 'createTarifa'])
        ->name('tarifas.create');
    Route::post('/configuracion/tarifas', [ConfiguracionController::class, 'storeTarifa'])
        ->name('tarifas.store');

    // --- F. Plan de Cuentas (PUC) ---
    Route::get('/configuracion/cuentas', [PlanCuentaController::class, 'index'])
        ->name('cuentas.index');
    Route::get('/configuracion/cuentas/crear', [PlanCuentaController::class, 'create'])
        ->name('cuentas.create');
    Route::post('/configuracion/cuentas', [PlanCuentaController::class, 'store'])
        ->name('cuentas.store');

});

    // MÓDULO DE PAGOS
    Route::get('/pagos', [PagosController::class, 'index'])->name('pagos.index');
    Route::get('/pagos/dashboard', [PagosController::class, 'dashboard'])->name('pagos.dashboard');
    Route::get('/pagos/deudores', [PagosController::class, 'estudianteDeudores'])->name('pagos.estudiantes-deudores');
    Route::get('/pagos/estudiantes', [PagosController::class, 'estudiantesGeneral'])->name('pagos.estudiantes-general');
    Route::get('/pagos/historial-pagos', [PagosController::class, 'historialPagos'])->name('pagos.historial');
    Route::post('/pagos', [PagosController::class, 'store'])->name('pagos.store');
    Route::get('/pagos/recibo/{id}', [PagosController::class, 'verRecibo'])->name('pagos.recibo');
    Route::get('/pagos/recibo/{id}/descargar', [PagosController::class, 'descargarRecibo'])->name('pagos.descargar');
    Route::post('/pagos/{id}/anular', [PagosController::class, 'anular'])->name('pagos.anular');
    Route::get('/pagos/listado', [PagosController::class, 'listado'])->name('pagos.listado');
    
    // API para obtener deudas (AJAX)
    Route::get('/api/pagos/deudas/{estudiante_id}', [PagosController::class, 'obtenerDeudas'])->name('api.pagos.deudas');
    Route::post('/api/pagos/validar', [PagosController::class, 'validarPago'])->name('api.pagos.validar');

// Ruta para Cerrar Sesión (Logout)
Route::post('/logout', function () {
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');