<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreFotoRequest;
use App\Http\Requests\Admin\UpdateFotoRequest;
use App\Models\Categoria;
use App\Models\FotoGaleria;
use App\Services\GaleriaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class GaleriaController extends Controller
{
    public function __construct(private readonly GaleriaService $galeria) {}

    public function index(): View
    {
        Gate::authorize('viewAny', FotoGaleria::class);

        return view('admin.galeria.index', ['fotos' => FotoGaleria::ordenadas()->with('categoria')->get()]);
    }

    public function create(): View
    {
        Gate::authorize('create', FotoGaleria::class);

        return view('admin.galeria.create', [
            'foto' => new FotoGaleria(['visible' => true]),
            'categorias' => Categoria::orderBy('nombre')->get(),
        ]);
    }

    public function store(StoreFotoRequest $request): RedirectResponse
    {
        $this->galeria->subir($request->file('foto'), $request->datosFoto(), $request->user()->id);

        return redirect()->route('admin.galeria.index')->with('ok', 'Foto publicada en la galería');
    }

    public function edit(FotoGaleria $foto): View
    {
        Gate::authorize('update', $foto);

        return view('admin.galeria.edit', ['foto' => $foto, 'categorias' => Categoria::orderBy('nombre')->get()]);
    }

    public function update(UpdateFotoRequest $request, FotoGaleria $foto): RedirectResponse
    {
        $this->galeria->actualizar($foto, $request->datosFoto(), $request->file('foto'));

        return redirect()->route('admin.galeria.index')->with('ok', 'Foto actualizada');
    }

    public function destroy(FotoGaleria $foto): RedirectResponse
    {
        Gate::authorize('delete', $foto);
        $this->galeria->eliminar($foto);

        return redirect()->route('admin.galeria.index')->with('ok', 'Foto eliminada');
    }

    public function mover(Request $request, FotoGaleria $foto): RedirectResponse
    {
        Gate::authorize('update', $foto);
        $this->galeria->mover($foto, $request->input('direccion') === 'abajo' ? 1 : -1);

        return back();
    }
}
