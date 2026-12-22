<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Actividad;
use App\Models\EstadoOpinion;
use App\Models\Opinion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Moderación de opiniones: filtrar por actividad, estrellas y estado,
 * publicar, ocultar, regresar a revisión, responder y eliminar.
 */
class OpinionController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Opinion::class);

        $datos = $request->validate([
            'actividad' => 'nullable|integer',
            'estrellas' => 'nullable|integer|between:1,5',
            'estado' => 'nullable|string',
        ]);

        $estados = EstadoOpinion::pluck('id', 'clave');

        $opiniones = Opinion::query()
            ->with('actividad', 'estado')
            ->when($datos['actividad'] ?? null, fn ($q, $v) => $q->where('actividad_id', $v))
            ->when($datos['estrellas'] ?? null, fn ($q, $v) => $q->where('calificacion', $v))
            ->when($datos['estado'] ?? null, fn ($q, $v) => $q->where('estado_opinion_id', $estados[$v] ?? 0))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.resenas.index', [
            'opiniones' => $opiniones,
            'actividades' => Actividad::orderBy('nombre')->get(['id', 'nombre']),
            'filtros' => $datos,
            'conteos' => Opinion::join('estados_opinion', 'estados_opinion.id', '=', 'opiniones.estado_opinion_id')
                ->selectRaw('estados_opinion.clave, COUNT(*) as n')->groupBy('estados_opinion.clave')->pluck('n', 'clave'),
        ]);
    }

    public function cambiarEstado(Request $request, Opinion $opinion): RedirectResponse
    {
        Gate::authorize('update', $opinion);
        $clave = $request->validate(['estado' => 'required|exists:estados_opinion,clave'])['estado'];
        $opinion->update(['estado_opinion_id' => EstadoOpinion::where('clave', $clave)->value('id')]);

        return back()->with('ok', 'Reseña actualizada.');
    }

    public function responder(Request $request, Opinion $opinion): RedirectResponse
    {
        Gate::authorize('update', $opinion);
        $datos = $request->validate(['respuesta' => 'required|string|max:800']);
        $opinion->update(['respuesta' => $datos['respuesta'], 'respondida_en' => now()]);

        return back()->with('ok', 'Respuesta publicada.');
    }

    public function destroy(Opinion $opinion): RedirectResponse
    {
        Gate::authorize('delete', $opinion);
        if ($opinion->foto) {
            Storage::disk('public')->delete($opinion->foto);
        }
        $opinion->delete();

        return back()->with('ok', 'Reseña eliminada.');
    }
}
