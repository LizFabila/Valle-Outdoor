<?php

namespace App\Http\Controllers;

use App\Enums\EstadoResena;
use App\Http\Requests\StoreResenaRequest;
use App\Models\Resena;
use App\Models\Servicio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Formulario público de reseñas. No exige una reserva previa:
 * cualquier visitante puede dejar su opinión y pasa por moderación del equipo.
 */
class ResenaController extends Controller
{
    public function create(): View
    {
        return view('resenas.create', ['servicios' => Servicio::activos()->get()]);
    }

    public function store(StoreResenaRequest $request): RedirectResponse
    {
        $datos = $request->validated();
        if ($request->hasFile('foto')) {
            $datos['foto'] = $request->file('foto')->store('resenas', 'public');
        }

        Resena::create([
            ...$datos,
            'estado' => EstadoResena::EnRevision,
            'publicada' => false,
        ]);

        return redirect()->route('resenas.create')
            ->with('ok', '¡Gracias! Tu reseña quedó registrada. La revisaremos antes de publicarla.');
    }
}
