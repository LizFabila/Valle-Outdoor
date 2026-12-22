<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PanelService;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/** Resumen general del panel: indicadores y gráficas. */
class PanelController extends Controller
{
    public function __invoke(PanelService $panel): View
    {
        Gate::authorize('acceder-admin');

        return view('admin.panel.index', [
            'indicadores' => $panel->indicadores(),
            'masSolicitadas' => $panel->actividadesMasSolicitadas(),
            'ingresosPorMes' => $panel->ingresosPorMes(6),
            'reservasPorEstado' => $panel->reservasPorEstado(),
            'proximas' => $panel->proximasSalidas(6),
        ]);
    }
}
