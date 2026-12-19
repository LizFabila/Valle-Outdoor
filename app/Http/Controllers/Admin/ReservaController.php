<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EstadoReserva;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ValidarPagoRequest;
use App\Models\Reserva;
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

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Reserva::class);

        $filtro = $request->query('estado', EstadoReserva::PendienteValidacion->value);

        $lista = Reserva::with('servicio')
            ->when($filtro !== 'todas', fn ($q) => $q->where('estado', $filtro))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.reservas.index', [
            'reservas' => $lista,
            'filtro' => $filtro,
            'indicadores' => $this->reservas->indicadores(),
        ]);
    }

    /** Pantalla de validación: comprobante junto a los datos de la reserva. */
    public function show(Reserva $reserva): View
    {
        Gate::authorize('view', $reserva);

        return view('admin.reservas.show', [
            'reserva' => $reserva->load('servicio', 'validador'),
            'motivos' => ReservaService::MOTIVOS_RECHAZO,
        ]);
    }

    /** Entrega el archivo del comprobante (está en disco privado). */
    public function comprobante(Reserva $reserva): StreamedResponse
    {
        Gate::authorize('view', $reserva);
        abort_unless($reserva->tieneComprobante(), 404);

        return Storage::disk(ReservaService::DISCO_COMPROBANTES)
            ->response($reserva->comprobante_ruta, $reserva->comprobante_nombre);
    }

    public function validar(ValidarPagoRequest $request, Reserva $reserva): RedirectResponse
    {
        if ($request->input('accion') === 'confirmar') {
            $this->reservas->confirmarPago($reserva, $request->user());
            $mensaje = "Reserva {$reserva->folio} confirmada.";
        } else {
            $this->reservas->rechazarPago($reserva, $request->user(), $request->input('motivo'));
            $mensaje = "Pago de {$reserva->folio} rechazado. El cliente verá el motivo al consultar su folio.";
        }

        return redirect()->route('admin.reservas.index')->with('ok', $mensaje);
    }
}
