<?php

use App\Http\Controllers\ActaController;
use App\Http\Controllers\BautismoController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PapeleraController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('dashboard');

// Búsqueda rápida (JSON) usada por el buscador del dashboard.
Route::get('bautismos/buscar', [BautismoController::class, 'buscar'])->name('bautismos.buscar');

// Impresión de varias actas a la vez (?ids[]=1&ids[]=2…).
Route::get('bautismos/actas', [ActaController::class, 'lote'])->name('bautismos.actas.lote');

Route::get('bautismos/{bautismo}', [BautismoController::class, 'show'])
    ->withTrashed()->whereNumber('bautismo')->name('bautismos.show');
Route::resource('bautismos', BautismoController::class)->except('show');

Route::get('bautismos/{bautismo}/acta', [ActaController::class, 'mostrar'])->name('bautismos.acta');

Route::prefix('papelera')->name('papelera.')->group(function () {
    Route::get('/', [PapeleraController::class, 'index'])->name('index');
    Route::patch('{bautismo}/restaurar', [PapeleraController::class, 'restaurar'])->withTrashed()->name('restaurar');
    Route::delete('{bautismo}', [PapeleraController::class, 'destruir'])->withTrashed()->name('destruir');
});

Route::get('configuracion', [ConfiguracionController::class, 'edit'])->name('configuracion.edit');
Route::put('configuracion', [ConfiguracionController::class, 'update'])->name('configuracion.update');
Route::get('configuracion/logo', [ConfiguracionController::class, 'logo'])->name('configuracion.logo');
