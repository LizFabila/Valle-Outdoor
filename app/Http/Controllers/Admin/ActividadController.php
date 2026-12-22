<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\ActividadConReservasException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreActividadRequest;
use App\Http\Requests\Admin\UpdateActividadRequest;
use App\Models\Actividad;
use App\Models\Categoria;
use App\Models\DiaSemana;
use App\Models\Zona;
use App\Services\ActividadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/** CRUD de actividades (en el menú del panel se llaman "Servicios"). */
class ActividadController extends Controller
{
    public function __construct(private readonly ActividadService $actividades) {}

    public function index(): View
    {
        Gate::authorize('viewAny', Actividad::class);

        return view('admin.servicios.index', [
            'actividades' => Actividad::with('categoria', 'horarios')->orderBy('orden')->orderBy('id')->withCount('reservas')->get(),
            // Para el formulario de alta que se abre en la misma página.
            'nueva' => new Actividad(['activa' => true]),
            ...$this->catalogos(),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Actividad::class);

        return view('admin.servicios.create', [
            'actividad' => new Actividad(['activa' => true]),
            ...$this->catalogos(),
        ]);
    }

    public function store(StoreActividadRequest $request): RedirectResponse
    {
        $this->actividades->crear(
            $request->datosActividad(), $request->validated('dias'), $request->validated('horas'),
            $request->validated('requisitos', []), $request->file('imagen'),
        );

        return redirect()->route('admin.servicios.index')->with('ok', 'Actividad creada y publicada');
    }

    public function show(Actividad $actividad): View
    {
        Gate::authorize('view', $actividad);

        return view('admin.servicios.show', [
            'actividad' => $actividad->load('categoria', 'zona', 'requisitos', 'horarios')->loadCount('reservas'),
            'proximas' => $actividad->reservas()->conDetalle()->whereDate('fecha', '>=', today())->orderBy('fecha')->take(8)->get(),
        ]);
    }

    public function edit(Actividad $actividad): View
    {
        Gate::authorize('update', $actividad);

        return view('admin.servicios.edit', [
            'actividad' => $actividad->load('requisitos', 'horarios'),
            ...$this->catalogos(),
        ]);
    }

    public function update(UpdateActividadRequest $request, Actividad $actividad): RedirectResponse
    {
        $this->actividades->actualizar(
            $actividad, $request->datosActividad(), $request->validated('dias'), $request->validated('horas'),
            $request->validated('requisitos', []), $request->file('imagen'),
        );

        return redirect()->route('admin.servicios.index')->with('ok', 'Actividad actualizada');
    }

    public function destroy(Actividad $actividad): RedirectResponse
    {
        Gate::authorize('delete', $actividad);

        try {
            $this->actividades->eliminar($actividad);
        } catch (ActividadConReservasException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.servicios.index')->with('ok', 'Actividad eliminada');
    }

    private function catalogos(): array
    {
        return [
            'categorias' => Categoria::orderBy('nombre')->get(),
            'zonas' => Zona::orderBy('nombre')->get(),
            'dias' => DiaSemana::orderBy('id')->get(),
        ];
    }
}
