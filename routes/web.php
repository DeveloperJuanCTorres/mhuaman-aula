<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Auth::routes();

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/cursos', [App\Http\Controllers\CursoController::class, 'index'])->name('cursos');
Route::get('/certificados', [App\Http\Controllers\CertificadoController::class, 'index'])->name('certificados');
Route::get('/configuracion', [App\Http\Controllers\ConfiguracionController::class, 'index'])->name('configuracion');
Route::get('/cursodetalle', [App\Http\Controllers\CursoController::class, 'detalle'])->name('cursodetalle');