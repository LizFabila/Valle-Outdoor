<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EstadoReserva;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ValidarPagoRequest;
use App\Models\MotivoRechazo;
use App\Models\Reserva;
use App\Services\PanelService;
use App\Services\ReservaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReservaController extends Controller
{
    public function __construct(private readonly ReservaService $reservas) {}

    public function index(Request $request, PanelService $panel): View
    {
        Gate::authorize('viewAny', Reserva::class);

        $filtro = $request->query('estado', EstadoReserva::PendienteValidacion->value);
        $estado = EstadoReserva::tryFrom($filtro);

        $lista = Reserva::conDetalle()
            ->when($estado, fn ($q) => $q->enEstado($estado))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.reservas.index', [
            'reservas' => $lista,
            'filtro' => $filtro,
            'indicadores' => $panel->indicadores(),
        ]);
    }

    /** Pantalla de validación: comprobante junto a los datos de la reserva. */
    public function show(Reserva $reserva): View
    {
        Gate::authorize('view', $reserva);

        return view('admin.reservas.show', [
            'reserva' => $reserva->load('horario.actividad.categoria', 'horario.dia', 'cliente', 'ultimoPago.motivo', 'ultimoPago.revisor', 'pagos'),
            'motivos' => MotivoRechazo::orderBy('id')->get(),
        ]);
    }

    /** Entrega el archivo del último comprobante (está en disco privado). */
    public function comprobante(Reserva $reserva): StreamedResponse
    {
        Gate::authorize('view', $reserva);
        $pago = $reserva->ultimoPago;
        abort_unless($pago, 404);

        return Storage::disk(ReservaService::DISCO_COMPROBANTES)->response($pago->comprobante_ruta, $pago->comprobante_nombre);
    }

    public function validar(ValidarPagoRequest $request, Reserva $reserva): RedirectResponse
    {
        if ($request->input('accion') === 'confirmar') {
            $this->reservas->confirmarPago($reserva, $request->user());
            $mensaje = "Reserva {$reserva->folio} confirmada.";
        } else {
            $this->reservas->rechazarPago($reserva, $request->user(), (int) $request->input('motivo_rechazo_id'));
            $mensaje = "Pago de {$reserva->folio} rechazado. El cliente verá el motivo al consultar su folio.";
        }

        return redirect()->route('admin.reservas.index')->with('ok', $mensaje);
    }
}
