<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use App\Services\ReservaService;
use Illuminate\View\View;

/**
 * Ficha pública de una actividad: muestra duración, horarios, cupo,
 * descripción y recomendaciones, con un botón arriba para reservar.
 */
class ServicioController extends Controller
{
    public function show(Servicio $servicio, ReservaService $reservas): View
    {
        abort_unless($servicio->activo, 404);

        return view('servicios.show', [
            'servicio' => $servicio,
            'disponibilidadHoy' => $reservas->disponibilidad($servicio, now()->addDay()->toDateString()),
        ]);
    }
}
