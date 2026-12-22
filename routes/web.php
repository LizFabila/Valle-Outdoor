<?php

use App\Http\Controllers\ActividadController;
use App\Http\Controllers\ActividadesController;
use App\Http\Controllers\Admin\ActividadController as AdminActividadController;
use App\Http\Controllers\Admin\CalendarioController;
use App\Http\Controllers\Admin\GaleriaController;
use App\Http\Controllers\Admin\OpinionController as AdminOpinionController;
use App\Http\Controllers\Admin\PanelController;
use App\Http\Controllers\Admin\ReservaController as AdminReservaController;
use App\Http\Controllers\Admin\ZonaController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegistroController;
use App\Http\Controllers\ConsultaReservaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MisReservasController;
use App\Http\Controllers\OpinionController;
use App\Http\Controllers\ReservaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Sitio público
|--------------------------------------------------------------------------
*/
// Lo primero que ve el visitante: el catálogo de actividades.
// La portada de siempre sigue disponible en /inicio.
Route::get('/', ActividadesController::class)->name('actividades');
Route::get('/inicio', HomeController::class)->name('home');
Route::view('/creditos-fotos', 'creditos')->name('creditos');

// Cualquiera puede consultar horarios disponibles...
// Detalle público de la actividad: cualquier visitante lo puede ver.
Route::get('/servicios/{actividad:slug}', [ActividadController::class, 'show'])->name('servicios.show');
Route::get('/servicios/{actividad:slug}/disponibilidad', [ReservaController::class, 'disponibilidad'])->name('reservas.disponibilidad');

// ...pero reservar exige iniciar sesión o crear una cuenta.
Route::middleware(['auth', 'cliente'])->group(function () {
    Route::get('/servicios/{actividad:slug}/reservar', [ReservaController::class, 'create'])->name('reservas.create');
    Route::post('/servicios/{actividad:slug}/reservar', [ReservaController::class, 'store'])->name('reservas.store');
    Route::get('/mis-reservas', MisReservasController::class)->name('mis-reservas');
});

// Páginas de una reserva concreta: solo con URL firmada.
Route::middleware('signed')->group(function () {
    Route::get('/reservas/{reserva}/pago', [ReservaController::class, 'pago'])->name('reservas.pago');
    Route::post('/reservas/{reserva}/comprobante', [ReservaController::class, 'subirComprobante'])->name('reservas.comprobante');
    Route::get('/reservas/{reserva}', [ReservaController::class, 'show'])->name('reservas.show');
});

Route::get('/opiniones/nueva', [OpinionController::class, 'create'])->name('resenas.create');
Route::post('/opiniones/nueva', [OpinionController::class, 'store'])->name('resenas.store')->middleware('throttle:5,60');

Route::get('/mi-reserva', [ConsultaReservaController::class, 'index'])->name('consulta.index');
Route::post('/mi-reserva', [ConsultaReservaController::class, 'buscar'])->name('consulta.buscar')->middleware('throttle:10,1');

/*
|--------------------------------------------------------------------------
| Cuentas: clientes y administrador usan el mismo acceso
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/ingresar', [LoginController::class, 'create'])->name('login');
    Route::post('/ingresar', [LoginController::class, 'store'])->name('login.store')->middleware('throttle:5,1');
    Route::get('/registro', [RegistroController::class, 'create'])->name('registro');
    Route::post('/registro', [RegistroController::class, 'store'])->name('registro.store')->middleware('throttle:5,1');
});
Route::redirect('/admin/login', '/ingresar');
Route::post('/salir', [LoginController::class, 'destroy'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Panel de administración
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'can:acceder-admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', PanelController::class)->name('panel');
    Route::get('calendario', CalendarioController::class)->name('calendario');

    Route::get('reservas', [AdminReservaController::class, 'index'])->name('reservas.index');
    Route::get('reservas/{reserva}', [AdminReservaController::class, 'show'])->name('reservas.show');
    Route::get('reservas/{reserva}/comprobante', [AdminReservaController::class, 'comprobante'])->name('reservas.comprobante');
    Route::patch('reservas/{reserva}/validar', [AdminReservaController::class, 'validar'])->name('reservas.validar');

    Route::resource('servicios', AdminActividadController::class)->parameters(['servicios' => 'actividad']);
    Route::resource('zonas', ZonaController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::resource('galeria', GaleriaController::class)->except('show')->parameters(['galeria' => 'foto']);
    Route::patch('galeria/{foto}/mover', [GaleriaController::class, 'mover'])->name('galeria.mover');

    Route::get('resenas', [AdminOpinionController::class, 'index'])->name('resenas.index');
    Route::patch('resenas/{opinion}/estado', [AdminOpinionController::class, 'cambiarEstado'])->name('resenas.estado');
    Route::patch('resenas/{opinion}/responder', [AdminOpinionController::class, 'responder'])->name('resenas.responder');
    Route::delete('resenas/{opinion}', [AdminOpinionController::class, 'destroy'])->name('resenas.destroy');
});
