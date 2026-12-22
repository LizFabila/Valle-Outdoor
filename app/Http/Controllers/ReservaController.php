<?php

namespace App\Http\Controllers;

use App\Exceptions\SinCupoException;
use App\Http\Requests\Reservas\StoreReservaRequest;
use App\Http\Requests\Reservas\SubirComprobanteRequest;
use App\Models\Actividad;
use App\Models\Reserva;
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

    public function create(Actividad $actividad): View
    {
        abort_unless($actividad->activa, 404);

        // Primer día desde mañana en que la actividad tiene salidas.
        $fecha = collect(range(1, 7))
            ->map(fn ($d) => now()->addDays($d)->toDateString())
            ->first(fn ($f) => $this->reservas->horariosDelDia($actividad, $f)->isNotEmpty()) ?? now()->addDay()->toDateString();

        return view('reservas.create', [
            'actividad' => $actividad->load('requisitos', 'horarios'),
            'fechaMinima' => now()->addDay()->toDateString(),
            'fechaSugerida' => $fecha,
            'disponibilidad' => $this->reservas->disponibilidad($actividad, old('fecha', $fecha)),
        ]);
    }

    /** JSON para refrescar los horarios cuando el cliente cambia la fecha. */
    public function disponibilidad(Request $request, Actividad $actividad): JsonResponse
    {
        $request->validate(['fecha' => ['required', 'date']]);

        return response()->json($this->reservas->disponibilidad($actividad, $request->input('fecha')));
    }

    public function store(StoreReservaRequest $request, Actividad $actividad): RedirectResponse
    {
        try {
            $reserva = $this->reservas->crear($request->horario(), $request->user(), $request->validated());
        } catch (SinCupoException $e) {
            return back()->withInput()->withErrors(['personas' => $e->getMessage()]);
        }

        return redirect()->to($this->urlFirmada('reservas.pago', $reserva));
    }

    public function pago(Reserva $reserva): View|RedirectResponse
    {
        $reserva->loadMissing('horario.actividad.categoria', 'ultimoPago.motivo');

        if (! $reserva->estado->aceptaComprobante()) {
            return redirect()->to($this->urlFirmada('reservas.show', $reserva));
        }

        return view('reservas.pago', [
            'reserva' => $reserva,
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
            'reserva' => $reserva->load('horario.actividad.categoria', 'horario.dia', 'cliente', 'ultimoPago.motivo'),
            'accionComprobante' => $this->urlFirmada('reservas.comprobante', $reserva),
        ]);
    }

    private function urlFirmada(string $ruta, Reserva $reserva): string
    {
        return URL::signedRoute($ruta, $reserva);
    }
}
