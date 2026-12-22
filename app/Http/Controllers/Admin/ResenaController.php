<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EstadoResena;
use App\Http\Controllers\Controller;
use App\Models\Resena;
use App\Models\Servicio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Panel de reseñas (inspirado en el panel de Mil Cumbres).
 * Permite filtrar por experiencia y estrellas, publicar, ocultar, regresar a
 * revisión, responder al cliente y eliminar.
 */
class ResenaController extends Controller
{
    use \Illuminate\Foundation\Auth\Access\AuthorizesRequests;
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Resena::class);

        $datos = $request->validate([
            'servicio' => 'nullable|integer',
            'estrellas' => 'nullable|integer|between:1,5',
            'estado' => 'nullable|string',
        ]);

        $resenas = Resena::query()
            ->with('servicio')
            ->when($datos['servicio'] ?? null, fn ($q, $v) => $q->where('servicio_id', $v))
            ->when($datos['estrellas'] ?? null, fn ($q, $v) => $q->where('estrellas', $v))
            ->when($datos['estado'] ?? null, fn ($q, $v) => $q->where('estado', $v))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.resenas.index', [
            'resenas' => $resenas,
            'servicios' => Servicio::orderBy('nombre')->get(['id', 'nombre']),
            'filtros' => $datos,
            'conteos' => Resena::query()->selectRaw('estado, COUNT(*) as n')->groupBy('estado')->pluck('n', 'estado'),
        ]);
    }

    public function cambiarEstado(Request $request, Resena $resena): RedirectResponse
    {
        $this->authorize('update', $resena);
        $estado = EstadoResena::from($request->validate(['estado' => 'required|string'])['estado']);
        $resena->update(['estado' => $estado, 'publicada' => $estado === EstadoResena::Publicada]);

        return back()->with('ok', 'Reseña actualizada.');
    }

    public function responder(Request $request, Resena $resena): RedirectResponse
    {
        $this->authorize('update', $resena);
        $datos = $request->validate(['respuesta' => 'required|string|max:800']);
        $resena->update(['respuesta' => $datos['respuesta'], 'respondida_en' => now()]);

        return back()->with('ok', 'Respuesta publicada.');
    }

    public function destroy(Resena $resena): RedirectResponse
    {
        $this->authorize('delete', $resena);
        if ($resena->foto) {
            Storage::disk('public')->delete($resena->foto);
        }
        $resena->delete();

        return back()->with('ok', 'Reseña eliminada.');
    }
}
