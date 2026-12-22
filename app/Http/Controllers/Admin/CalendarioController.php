<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PanelService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/** Calendario mensual de salidas: qué días hay actividades y cuánta gente va. */
class CalendarioController extends Controller
{
    public function __invoke(Request $request, PanelService $panel): View
    {
        Gate::authorize('acceder-admin');

        // Mes a mostrar: ?mes=2026-12 (por defecto el actual).
        $mes = rescue(fn () => Carbon::createFromFormat('Y-m', (string) $request->query('mes'))->startOfMonth(), null, false)
            ?? now()->startOfMonth();

        return view('admin.calendario.index', [
            'calendario' => $panel->calendario($mes),
            'mes' => $mes,
        ]);
    }
}
