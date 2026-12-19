<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CategoriaActividad;
use App\Exceptions\ServicioConReservasException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreServicioRequest;
use App\Http\Requests\Admin\UpdateServicioRequest;
use App\Models\Servicio;
use App\Services\ServicioService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ServicioController extends Controller
{
    public function __construct(private readonly ServicioService $servicios) {}

    public function index(): View
    {
        Gate::authorize('viewAny', Servicio::class);

        return view('admin.servicios.index', [
            'servicios' => Servicio::orderBy('orden')->orderBy('id')->withCount('reservas')->get(),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Servicio::class);

        return view('admin.servicios.create', [
            'servicio' => new Servicio(['activo' => true, 'horarios' => []]),
            'categorias' => CategoriaActividad::opciones(),
        ]);
    }

    public function store(StoreServicioRequest $request): RedirectResponse
    {
        $this->servicios->crear($request->datosServicio(), $request->file('imagen'));

        return redirect()->route('admin.servicios.index')->with('ok', 'Servicio creado y publicado');
    }

    public function show(Servicio $servicio): View
    {
        Gate::authorize('view', $servicio);

        return view('admin.servicios.show', [
            'servicio' => $servicio->loadCount('reservas'),
            'proximas' => $servicio->reservas()->whereDate('fecha', '>=', today())->orderBy('fecha')->take(8)->get(),
        ]);
    }

    public function edit(Servicio $servicio): View
    {
        Gate::authorize('update', $servicio);

        return view('admin.servicios.edit', [
            'servicio' => $servicio,
            'categorias' => CategoriaActividad::opciones(),
        ]);
    }

    public function update(UpdateServicioRequest $request, Servicio $servicio): RedirectResponse
    {
        $this->servicios->actualizar($servicio, $request->datosServicio(), $request->file('imagen'));

        return redirect()->route('admin.servicios.index')->with('ok', 'Servicio actualizado');
    }

    public function destroy(Servicio $servicio): RedirectResponse
    {
        Gate::authorize('delete', $servicio);

        try {
            $this->servicios->eliminar($servicio);
        } catch (ServicioConReservasException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.servicios.index')->with('ok', 'Servicio eliminado');
    }
}
