<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PruebaController;


Route::view('/', 'welcome')->name('inicio');
Route::view('/login', 'layouts.login')->name('login');

Route::get('/admin', [AdminController::class, 'index'])->name('admin');
Route::get('/alumno', [AlumnoController::class, 'index'])->name('alumno');

Route::get('/responder-prueba', [PruebaController::class, 'mostrarPruebasDisponibles'])->name('prueba.disponibles');
Route::get('/responder-prueba/{prueba_id}', [PruebaController::class, 'mostrarPrueba'])->name('prueba.mostrar');
Route::post('/responder-prueba/{prueba_id}/guardar-respuestas', [PruebaController::class, 'guardarRespuestas'])->name('prueba.guardar');





Route::post('/inicia-sesion', [LoginController::class, 'iniciarSesion'])->name('inicia-sesion');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
