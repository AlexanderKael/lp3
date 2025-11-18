<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TallerController;
use App\Http\Controllers\ReservaController;

Route::get('/', [TallerController::class, 'index'])->name('inicio');

Auth::routes();

Route::middleware('auth')->group(function () {

    Route::get('/talleres', [TallerController::class, 'index'])->name('talleres.index');
    Route::get('/taller/{id}', [TallerController::class, 'mostrar'])->name('talleres.mostrar');

    Route::get('/taller/{id}/reservar', [ReservaController::class, 'crear'])->name('reservas.crear');
    Route::post('/reservas', [ReservaController::class, 'guardar'])->name('reservas.guardar');

    Route::middleware('rol:taller')->group(function () {
        Route::get('/taller/panel', function () { return view('taller.panel'); })->name('taller.panel');
    });

    Route::middleware('rol:admin')->group(function () {
        Route::get('/admin/panel', function () { return view('admin.panel'); })->name('admin.panel');
    });
});
