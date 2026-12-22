<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOpinionRequest;
use App\Models\Actividad;
use App\Models\EstadoOpinion;
use App\Models\Opinion;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Formulario público de opiniones. No exige una reserva previa:
 * cualquier visitante puede dejar su opinión y pasa por moderación del equipo.
 */
class OpinionController extends Controller
{
    public function create(): View
    {
        return view('resenas.create', ['actividades' => Actividad::activas()->get()]);
    }

    public function store(StoreOpinionRequest $request): RedirectResponse
    {
        $datos = $request->validated();
        if ($request->hasFile('foto')) {
            $datos['foto'] = $request->file('foto')->store('resenas', 'public');
        }

        Opinion::create([...$datos, 'estado_opinion_id' => EstadoOpinion::EN_REVISION]);

        return redirect()->route('resenas.create')
            ->with('ok', '¡Gracias! Tu reseña quedó registrada. La revisaremos antes de publicarla.');
    }
}
