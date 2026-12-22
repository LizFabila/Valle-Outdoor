<?php

namespace App\Providers;

use App\Enums\EstadoReserva;
use App\Enums\EstadoResena;
use App\Models\Resena;
use App\Models\Reserva;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Fechas en español ("hace 2 días", "19 de diciembre").
        Carbon::setLocale(config('app.locale'));

        // Puerta general del panel. Las acciones concretas se revisan en las Policies.
        Gate::policy(Resena::class, \App\Policies\ResenaPolicy::class);
        Gate::define('acceder-admin', fn (User $user) => $user->esAdmin());

        // Contador de pagos por validar en la barra lateral del panel.
        View::composer('layouts.admin', function ($view) {
            $view->with('pagosPorValidar', Reserva::where('estado', EstadoReserva::PendienteValidacion)->count());
            $view->with('resenasEnRevision', Resena::where('estado', EstadoResena::EnRevision)->count());
        });
    }
}
