<?php

namespace App\Http\Controllers;

use App\Http\Requests\Reservas\ConsultaReservaRequest;
use App\Services\ReservaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

/** "Mi reserva": el cliente busca su reserva con folio y correo. */
class ConsultaReservaController extends Controller
{
    public function index(): View
    {
        return view('consulta.index');
    }

    public function buscar(ConsultaReservaRequest $request, ReservaService $reservas): RedirectResponse
    {
        $reserva = $reservas->buscarPorFolioYCorreo($request->input('folio'), $request->input('correo'));

        if (! $reserva) {
            return back()->withInput()->withErrors(['folio' => 'No encontramos una reserva con ese folio y correo.']);
        }

        return redirect()->to(URL::signedRoute('reservas.show', $reserva));
    }
}
