<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Services\ReservaService;
use Illuminate\View\View;

/**
 * Ficha pública de una actividad: muestra duración, horarios, cupo,
 * descripción y recomendaciones, con un botón arriba para reservar.
 */
class ActividadController extends Controller
{
    public function show(Actividad $actividad, ReservaService $reservas): View
    {
        abort_unless($actividad->activa, 404);

        // Próximo día (desde mañana) en que hay salidas, para mostrar lugares libres.
        $fecha = collect(range(1, 7))
            ->map(fn ($d) => now()->addDays($d)->toDateString())
            ->first(fn ($f) => $reservas->horariosDelDia($actividad, $f)->isNotEmpty());

        return view('servicios.show', [
            'actividad' => $actividad->load('categoria', 'zona', 'requisitos', 'horarios'),
            'fechaDisponibilidad' => $fecha,
            'disponibilidadHoy' => $fecha ? $reservas->disponibilidad($actividad, $fecha) : [],
        ]);
    }
}
