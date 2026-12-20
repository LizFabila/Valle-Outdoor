<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

/** Historial de reservas del cliente que inició sesión. */
class MisReservasController extends Controller
{
    public function __invoke(Request $request): View
    {
        $reservas = $request->user()->reservas()
            ->with('servicio')
            ->latest()
            ->get()
            ->each(fn ($r) => $r->url_detalle = URL::signedRoute('reservas.show', $r));

        return view('mis-reservas.index', ['reservas' => $reservas]);
    }
}
