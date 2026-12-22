<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['cliente' => \App\Http\Middleware\SoloCliente::class]);
        // Invitado que intenta reservar: lo mandamos a iniciar sesión con un aviso
        // y, al entrar, Laravel lo regresa a la actividad que quería reservar.
        $middleware->redirectGuestsTo(function ($request) {
            session()->flash('aviso_login', 'Para reservar necesitas iniciar sesión o crear una cuenta. Es gratis y toma un minuto.');

            return route('login');
        });
        $middleware->redirectUsersTo(fn ($request) => $request->user()?->esAdmin()
            ? route('admin.reservas.index')
            : route('actividades'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
