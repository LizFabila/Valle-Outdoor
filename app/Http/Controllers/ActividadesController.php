<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use Illuminate\View\View;

/**
 * Página principal del sitio: el catálogo de actividades.
 * Se puede recorrer como invitado; el botón "Reservar" pide iniciar sesión.
 */
class ActividadesController extends Controller
{
    public function __invoke(): View
    {
        return view('actividades.index', [
            'actividades' => Actividad::activas()->with('categoria')->get(),
        ]);
    }
}
