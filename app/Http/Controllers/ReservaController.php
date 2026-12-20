<?php

namespace App\Http\Controllers;

use App\Exceptions\SinCupoException;
use App\Http\Requests\Reservas\StoreReservaRequest;
use App\Http\Requests\Reservas\SubirComprobanteRequest;
use App\Models\Reserva;
use App\Models\Servicio;
use App\Services\ReservaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

/**
 * Flujo público de reserva:
 * Ver el catálogo es libre; create y store requieren sesión (ver routes/web.php).
 * create (paso 1) -> store -> pago (paso 2) -> comprobante -> show (paso 3 / estado).
 * Las páginas de una reserva usan URLs firmadas para que nadie vea reservas ajenas.
 */
class ReservaController extends Controller
{
    public function __construct(private readonly ReservaService $reservas) {}

    public function create(Servicio $servicio): View
    {
        abort_unless($servicio->activo, 404);

        $fecha = now()->addDay()->toDateString();

        return view('reservas.create', [
            'servicio' => $servicio,
            'fechaMinima' => $fecha,
            'disponibilidad' => $this->reservas->disponibilidad($servicio, old('fecha', $fecha)),
        ]);
    }

    /** JSON para refrescar los horarios cuando el cliente cambia la fecha. */
    public function disponibilidad(Request $request, Servicio $servicio): JsonResponse
    {
        $request->validate(['fecha' => ['required', 'date']]);

        return response()->json($this->reservas->disponibilidad($servicio, $request->input('fecha')));
    }

    public function store(StoreReservaRequest $request, Servicio $servicio): RedirectResponse
    {
        try {
            $reserva = $this->reservas->crear($servicio, [
                ...$request->validated(),
                'user_id' => $request->user()->id,
            ]);
        } catch (SinCupoException $e) {
            return back()->withInput()->withErrors(['personas' => $e->getMessage()]);
        }

        return redirect()->to($this->urlFirmada('reservas.pago', $reserva));
    }

    public function pago(Reserva $reserva): View|RedirectResponse
    {
        if (! $reserva->estado->aceptaComprobante()) {
            return redirect()->to($this->urlFirmada('reservas.show', $reserva));
        }

        return view('reservas.pago', [
            'reserva' => $reserva->load('servicio'),
            'accion' => $this->urlFirmada('reservas.comprobante', $reserva),
            'urlDespues' => $this->urlFirmada('reservas.show', $reserva),
        ]);
    }

    public function subirComprobante(SubirComprobanteRequest $request, Reserva $reserva): RedirectResponse
    {
        $this->reservas->adjuntarComprobante($reserva, $request->file('comprobante'));

        return redirect()->to($this->urlFirmada('reservas.show', $reserva))
            ->with('recien_enviado', true);
    }

    public function show(Reserva $reserva): View
    {
        return view('reservas.show', [
            'reserva' => $reserva->load('servicio'),
            'accionComprobante' => $this->urlFirmada('reservas.comprobante', $reserva),
        ]);
    }

    private function urlFirmada(string $ruta, Reserva $reserva): string
    {
        return URL::signedRoute($ruta, $reserva);
    }
}
