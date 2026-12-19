<?php

namespace App\Services;

use App\Enums\EstadoReserva;
use App\Exceptions\SinCupoException;
use App\Models\Reserva;
use App\Models\Servicio;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Lógica de negocio de las reservas: cupo, folio, comprobantes y validación.
 * Los controladores solo reciben la petición y llaman a estos métodos.
 */
class ReservaService
{
    /** Horas que se aparta un lugar mientras el cliente paga. */
    public const HORAS_APARTADO = 24;

    /** Disco privado: los comprobantes nunca quedan en una URL pública. */
    public const DISCO_COMPROBANTES = 'local';

    public function lugaresOcupados(Servicio $servicio, string $fecha, string $horario): int
    {
        return (int) $servicio->reservas()
            ->whereDate('fecha', $fecha)
            ->where('horario', $horario)
            ->where(function ($q) {
                $q->whereIn('estado', [EstadoReserva::PendienteValidacion->value, EstadoReserva::Confirmada->value])
                    ->orWhere(fn ($q) => $q->where('estado', EstadoReserva::PendientePago->value)
                        ->where('apartado_hasta', '>', now()));
            })
            ->sum('personas');
    }

    public function lugaresDisponibles(Servicio $servicio, string $fecha, string $horario): int
    {
        return max(0, $servicio->cupo - $this->lugaresOcupados($servicio, $fecha, $horario));
    }

    /** Disponibilidad de todos los horarios de un servicio en una fecha. */
    public function disponibilidad(Servicio $servicio, string $fecha): array
    {
        return collect($servicio->horarios)
            ->map(fn (string $h) => ['horario' => $h, 'disponibles' => $this->lugaresDisponibles($servicio, $fecha, $h)])
            ->all();
    }

    /**
     * Crea la reserva en estado "pendiente de pago" y aparta el lugar.
     *
     * @throws SinCupoException
     */
    public function crear(Servicio $servicio, array $datos): Reserva
    {
        return DB::transaction(function () use ($servicio, $datos) {
            $disponibles = $this->lugaresDisponibles($servicio, $datos['fecha'], $datos['horario']);

            if ($datos['personas'] > $disponibles) {
                throw new SinCupoException($disponibles);
            }

            $reserva = $servicio->reservas()->create([
                ...$datos,
                'total' => $servicio->precio * $datos['personas'],
                'estado' => EstadoReserva::PendientePago,
                'apartado_hasta' => now()->addHours(self::HORAS_APARTADO),
            ]);

            $reserva->update(['folio' => 'VO-'.(1000 + $reserva->id)]);

            return $reserva;
        });
    }

    /** Guarda el comprobante y deja la reserva lista para que el admin la revise. */
    public function adjuntarComprobante(Reserva $reserva, UploadedFile $archivo): Reserva
    {
        if ($reserva->comprobante_ruta) {
            Storage::disk(self::DISCO_COMPROBANTES)->delete($reserva->comprobante_ruta);
        }

        $ruta = $archivo->store('comprobantes', self::DISCO_COMPROBANTES);

        $reserva->update([
            'comprobante_ruta' => $ruta,
            'comprobante_nombre' => $archivo->getClientOriginalName(),
            'estado' => EstadoReserva::PendienteValidacion,
            'motivo_rechazo' => null,
        ]);

        // TODO: enviar correo de "recibimos tu comprobante".
        return $reserva;
    }

    public function confirmarPago(Reserva $reserva, User $admin): Reserva
    {
        $reserva->update([
            'estado' => EstadoReserva::Confirmada,
            'validada_en' => now(),
            'validada_por' => $admin->id,
            'motivo_rechazo' => null,
        ]);

        // TODO: enviar correo de confirmación al cliente.
        return $reserva;
    }

    public function rechazarPago(Reserva $reserva, User $admin, string $motivo): Reserva
    {
        $reserva->update([
            'estado' => EstadoReserva::Rechazada,
            'validada_en' => now(),
            'validada_por' => $admin->id,
            'motivo_rechazo' => $motivo,
        ]);

        // TODO: enviar correo con el motivo del rechazo.
        return $reserva;
    }

    public function buscarPorFolioYCorreo(string $folio, string $correo): ?Reserva
    {
        return Reserva::where('folio', strtoupper(trim($folio)))
            ->whereRaw('LOWER(correo) = ?', [mb_strtolower(trim($correo))])
            ->first();
    }

    /** Totales para las tarjetas del panel. */
    public function indicadores(): array
    {
        $porEstado = Reserva::selectRaw('estado, COUNT(*) as total')->groupBy('estado')->pluck('total', 'estado');

        return [
            'por_validar' => (int) ($porEstado[EstadoReserva::PendienteValidacion->value] ?? 0),
            'sin_comprobante' => (int) ($porEstado[EstadoReserva::PendientePago->value] ?? 0),
            'confirmadas' => (int) ($porEstado[EstadoReserva::Confirmada->value] ?? 0),
            'ingresos' => (float) Reserva::where('estado', EstadoReserva::Confirmada)->sum('total'),
        ];
    }

    public const MOTIVOS_RECHAZO = [
        'El monto del comprobante no coincide con el total.',
        'El comprobante es ilegible.',
        'No se encontró el depósito en la cuenta.',
    ];
}
