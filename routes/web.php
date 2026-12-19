<?php

use App\Http\Controllers\Admin\GaleriaController;
use App\Http\Controllers\Admin\ReservaController as AdminReservaController;
use App\Http\Controllers\Admin\ServicioController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ConsultaReservaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReservaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Sitio público
|--------------------------------------------------------------------------
*/
Route::get('/', HomeController::class)->name('home');

Route::get('/servicios/{servicio:slug}/reservar', [ReservaController::class, 'create'])->name('reservas.create');
Route::post('/servicios/{servicio:slug}/reservar', [ReservaController::class, 'store'])->name('reservas.store');
Route::get('/servicios/{servicio:slug}/disponibilidad', [ReservaController::class, 'disponibilidad'])->name('reservas.disponibilidad');

// Páginas de una reserva concreta: solo con URL firmada.
Route::middleware('signed')->group(function () {
    Route::get('/reservas/{reserva}/pago', [ReservaController::class, 'pago'])->name('reservas.pago');
    Route::post('/reservas/{reserva}/comprobante', [ReservaController::class, 'subirComprobante'])->name('reservas.comprobante');
    Route::get('/reservas/{reserva}', [ReservaController::class, 'show'])->name('reservas.show');
});

Route::get('/mi-reserva', [ConsultaReservaController::class, 'index'])->name('consulta.index');
Route::post('/mi-reserva', [ConsultaReservaController::class, 'buscar'])->name('consulta.buscar')->middleware('throttle:10,1');

/*
|--------------------------------------------------------------------------
| Acceso del administrador
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [LoginController::class, 'create'])->name('login');
    Route::post('/admin/login', [LoginController::class, 'store'])->name('login.store')->middleware('throttle:5,1');
});
Route::post('/admin/logout', [LoginController::class, 'destroy'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Panel de administración
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'can:acceder-admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/reservas');

    Route::get('reservas', [AdminReservaController::class, 'index'])->name('reservas.index');
    Route::get('reservas/{reserva}', [AdminReservaController::class, 'show'])->name('reservas.show');
    Route::get('reservas/{reserva}/comprobante', [AdminReservaController::class, 'comprobante'])->name('reservas.comprobante');
    Route::patch('reservas/{reserva}/validar', [AdminReservaController::class, 'validar'])->name('reservas.validar');

    Route::resource('servicios', ServicioController::class);

    Route::resource('galeria', GaleriaController::class)->except('show')->parameters(['galeria' => 'foto']);
    Route::patch('galeria/{foto}/mover', [GaleriaController::class, 'mover'])->name('galeria.mover');
});
