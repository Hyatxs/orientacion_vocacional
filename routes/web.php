<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\ImportarDocentesController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PruebaController;
use App\Http\Controllers\SubirAlumnoController;
use App\Http\Controllers\SubirExamenController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'layouts.login')->name('login');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin');
    Route::get('/importar-alumno', [SubirAlumnoController::class, 'index'])->name('admin.subirAlumno');
    Route::post('/importar-alumno', [SubirAlumnoController::class, 'importarExcel'])->name('admin.importarExcel');
    // Ruta para importar tutores y orientadores desde un solo lugar
    Route::get('/admin/importar-docentes', [ImportarDocentesController::class, 'importarDocentes'])->name('admin.importarDocentes');
    Route::get('/admin/importar-docentes', [ImportarDocentesController::class, 'index'])->name('admin.importarDocentes');
    Route::post('/admin/importar-orientadores', [ImportarDocentesController::class, 'importarOrientadores'])->name('admin.importarOrientadores');
    Route::post('/admin/importar-tutores', [ImportarDocentesController::class, 'importarTutores'])->name('admin.importarTutores');
    //Crear nueva encuesta
    Route::get('/admin/crearNuevaEncuesta', [AdminController::class, 'crearNuevaPrueba'])->name('admin.nuevaEncuestas');
    Route::post('/admin/crearNuevaEncuesta/preview', [AdminController::class, 'preview'])->name('admin.nuevaEncuestas.preview');
    Route::post('/admin/guardarNuevaEncuesta', [AdminController::class, 'guardarEncuesta'])->name('admin.guardarNuevaEncuestas');
    //evaluaciones
    Route::get('/admin/evaluaciones', [AdminController::class, 'evaluaciones'])->name('admin.evaluaciones');
    Route::get('/admin/editar-prueba/{id}', [AdminController::class, 'editarPrueba'])->name('admin.editarPrueba');
    Route::post('/admin/exportar-prueba/{id}', [AdminController::class, 'exportarPrueba'])->name('admin.exportarPrueba');
    Route::delete('/admin/eliminar-prueba/{id}', [AdminController::class, 'eliminarPrueba'])->name('admin.eliminarPrueba');
    //progreso examenes
    Route::get('/admin/progreso-examenes', [AdminController::class, 'seleccionarPrueba'])->name('admin.progresoPrueba');
    Route::get('/admin/progreso-examenes/{id}', [AdminController::class, 'mostrarProgreso'])->name('admin.progresoPrueba.detalle');
    Route::get('/admin/progreso-datos/{id}', [AdminController::class, 'progresoPrueba'])->name('admin.progresoDatos');
    //importar examen
    Route::get('/admin/importar-encuesta', [SubirExamenController::class, 'index'])->name('admin.subirExamen');
    Route::post('/admin/importar-encuesta', [SubirExamenController::class, 'importarExamen'])->name('admin.importarExamen');
    //base de datos
    Route::get('/admin/database', [AdminController::class, 'baseDatos'])->name('admin.baseDeDatos');
    Route::post('/admin/create-backup', [BackupController::class, 'createBackup'])->name('admin.backup.create');
    Route::get('/admin/download-backup', [BackupController::class, 'download'])->name('admin.backup.download');
    Route::post('/admin/importar-database', [AdminController::class, 'importarDB'])->name('admin.importarDataBase');
    Route::post('/admin/refresh-database', [AdminController::class, 'refreshDB'])->name('admin.refreshDataBase');
    // Corregido el nombre de la ruta
    Route::get('/admin/respuestas/por-estudiante', [AdminController::class, 'mostrarRespuestasPorEstudiante'])->name('admin.respuestas.por_estudiante');
    Route::get('/admin/respuestas/por-pregunta', [AdminController::class, 'mostrarRespuestasPorPregunta'])->name('admin.respuestas.por_pregunta');
    Route::get('/admin/respuestas/por-unidad-academica', [AdminController::class, 'mostrarRespuestasPorUnidadAcademica'])->name('admin.respuestas.por_unidad_academica');
    // Rutas para gestionar alumnos
    Route::get('/admin/registrar-alumno', [AdminController::class, 'formularioRegistro'])->name('admin.registrarAlumno');
    Route::post('/admin/registrar-alumno', [AdminController::class, 'guardar'])->name('admin.guardarAlumno');
    Route::get('/admin/administrar-alumno', [AdminController::class, 'administrar'])->name('admin.administrarAlumno');
    Route::delete('/admin/alumno/{matricula}', [AdminController::class, 'eliminar'])->name('admin.eliminarAlumno');
    Route::put('/admin/alumno/{matricula}', [AdminController::class, 'actualizarAlumno'])->name('admin.actualizarAlumno');
    // Rutas para gestionar orientadores y tutores
    Route::get('admin/registrar-orientador', [AdminController::class, 'registrarOrientador'])->name('admin.registrarOrientador');
    Route::post('admin/guardar-orientador', [AdminController::class, 'guardarOrientador'])->name('admin.guardarOrientador');
    Route::get('admin/administrar-orientadores', [AdminController::class, 'administrarOrientadores'])->name('admin.administrarOrientadores');
    Route::delete('admin/eliminar-orientador/{id}', [AdminController::class, 'eliminarOrientador'])->name('admin.eliminarOrientador');
    Route::get('admin/registrar-tutor', [AdminController::class, 'registrarTutor'])->name('admin.registrarTutor');
    Route::post('admin/guardar-tutor', [AdminController::class, 'guardarTutor'])->name('admin.guardarTutor');
    Route::get('admin/administrar-tutores', [AdminController::class, 'administrarTutores'])->name('admin.administrarTutores');
    Route::delete('admin/eliminar-tutor/{id}', [AdminController::class, 'eliminarTutor'])->name('admin.eliminarTutor');
    //Plantillas
    Route::get('/descargar-plantilla-examenes', function () {
        $path = storage_path('app/public/plantillas/plantilla-examenes.xlsx');
        return response()->download($path, 'plantilla-examenes.xlsx');
    })->name('descargar.plantilla.examenes');
});

Route::middleware(['auth', 'alumno'])->group(function () {
    Route::get('/alumno', [AlumnoController::class, 'index'])->name('alumno');
    Route::get('/responder-prueba', [PruebaController::class, 'mostrarPruebasDisponibles'])->name('prueba.disponibles');
    // Por ejemplo desde una ruta solo para pruebas
    Route::get('/asignar-pruebas/{matricula}', [PruebaController::class, 'asignarPruebasNormales']);

    Route::get('/responder-prueba/{prueba_id}', [PruebaController::class, 'mostrarPrueba'])->name('prueba.mostrar');
    Route::post('/responder-prueba/{prueba_id}/guardar-respuestas', [PruebaController::class, 'guardarRespuestas'])->name('prueba.guardar');
    Route::post('/prueba/{prueba_id}/guardar-adicionales', [PruebaController::class, 'guardarRespuestasAdicionales'])->name('prueba.guardar.adicionales');
});


Route::post('/inicia-sesion', [LoginController::class, 'iniciarSesion'])->name('inicia-sesion');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
