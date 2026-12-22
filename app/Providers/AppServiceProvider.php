<?php

namespace App\Providers;

use App\Enums\EstadoReserva;
use App\Models\EstadoOpinion;
use App\Models\Opinion;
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

        // Puerta general del panel. Las acciones concretas se revisan en las Policies
        // (Actividad, Reserva y FotoGaleria se descubren solas por su nombre).
        Gate::policy(Opinion::class, \App\Policies\OpinionPolicy::class);
        Gate::define('acceder-admin', fn (User $user) => $user->esAdmin());

        // Contadores de la barra lateral del panel.
        View::composer('layouts.admin', function ($view) {
            $view->with('pagosPorValidar', Reserva::enEstado(EstadoReserva::PendienteValidacion)->count());
            $view->with('resenasEnRevision', Opinion::where('estado_opinion_id', EstadoOpinion::EN_REVISION)->count());
        });
    }
}
