<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ZonaRequest;
use App\Models\Zona;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/** Zonas de Valle de Bravo donde se realizan las actividades. */
class ZonaController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', Zona::class);

        return view('admin.zonas.index', [
            'zonas' => Zona::with(['actividades' => fn ($q) => $q->orderBy('nombre')])->orderBy('nombre')->get(),
        ]);
    }

    public function store(ZonaRequest $request): RedirectResponse
    {
        Zona::create($request->validated());

        return redirect()->route('admin.zonas.index')->with('ok', 'Zona agregada. Ya puedes elegirla al crear un servicio.');
    }

    public function update(ZonaRequest $request, Zona $zona): RedirectResponse
    {
        $zona->update($request->validated());

        return redirect()->route('admin.zonas.index')->with('ok', 'Zona actualizada.');
    }

    public function destroy(Zona $zona): RedirectResponse
    {
        if (! Gate::allows('delete', $zona)) {
            return back()->with('error', "No se puede borrar «{$zona->nombre}»: tiene actividades asignadas. Cámbialas de zona primero.");
        }

        $zona->delete();

        return redirect()->route('admin.zonas.index')->with('ok', 'Zona eliminada.');
    }
}
