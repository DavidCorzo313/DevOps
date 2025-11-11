<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SoporteController;
use App\Http\Controllers\PqrController;
use App\Http\Controllers\ConsultaPqrController;
use App\Http\Controllers\HistorialPqrController;
use App\Http\Controllers\AyudaController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Rutas principales del sistema PQR sin autenticación.
| La página inicial carga directamente el Dashboard.
|
*/

// =======================
// Página principal (Dashboard como inicio)
// =======================
Route::get('/', [DashboardController::class, 'index'])->name('inicio');

// =======================
// Módulo Dashboard
// =======================
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// =======================
// Módulo Soporte
// =======================
Route::prefix('soporte')->group(function () {
    Route::get('/', [SoporteController::class, 'crear'])->name('soporte.crear');
    Route::post('/', [SoporteController::class, 'guardar'])->name('soporte.guardar');
});

// =======================
// Módulo PQR
// =======================
Route::prefix('pqr')->group(function () {
    // Formulario principal
    Route::get('/', [PqrController::class, 'crear'])->name('pqr.crear');
    Route::post('/', [PqrController::class, 'guardar'])->name('pqr.guardar');

    // Centro de ayuda PQR
    Route::get('/ayuda', [AyudaController::class, 'index'])->name('pqr.ayuda');

    // Detalle individual (debe ir al final del grupo)
    Route::get('/{id_pqr}', [PqrController::class, 'detalle'])->name('pqr.detalle');
});

// =======================
// Módulo Consulta PQR
// =======================
Route::prefix('consulta')->group(function () {
    Route::get('/', [ConsultaPqrController::class, 'index'])->name('consulta.index');
    Route::post('/', [ConsultaPqrController::class, 'buscar'])->name('consulta.buscar');
});

// =======================
// Módulo Historial de PQR
// =======================
Route::get('/historial', [HistorialPqrController::class, 'index'])->name('historial.index');

// =======================
// Centro de Ayuda General
// =======================
Route::get('/ayuda', [AyudaController::class, 'index'])->name('ayuda.index');

// =======================
// Página de contacto
// =======================
Route::view('/contacto', 'contacto')->name('contacto');
