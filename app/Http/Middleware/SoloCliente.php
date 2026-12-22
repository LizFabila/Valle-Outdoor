<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Impide que el administrador use flujos de cliente (reservar, mis reservas) y
 * lo manda al panel con un aviso, para evitar confundir ambas vistas.
 */
class SoloCliente
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->esAdmin()) {
            return redirect()->route('admin.reservas.index')
                ->with('aviso', 'Estás con la cuenta de administrador. Para reservar entra con una cuenta de cliente.');
        }

        return $next($request);
    }
}
