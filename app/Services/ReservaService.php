<?php

namespace App\Services;

use App\Exceptions\SinCupoException;
use App\Models\Actividad;
use App\Models\EstadoPago;
use App\Models\Horario;
use App\Models\Pago;
use App\Models\Reserva;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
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

    public function lugaresOcupados(Horario $horario, string $fecha): int
    {
        return (int) $horario->reservas()->whereDate('fecha', $fecha)->ocupanCupo()->sum('cantidad_personas');
    }

    public function lugaresDisponibles(Horario $horario, string $fecha): int
    {
        return max(0, $horario->actividad->cupo_maximo - $this->lugaresOcupados($horario, $fecha));
    }

    /** Salidas de la actividad que caen en el día de la semana de esa fecha. */
    public function horariosDelDia(Actividad $actividad, string $fecha): Collection
    {
        return $actividad->horarios()
            ->where('activo', true)
            ->where('dia_semana_id', Carbon::parse($fecha)->isoWeekday())
            ->get()
            ->each->setRelation('actividad', $actividad);
    }

    /** Lugares libres de cada salida en una fecha. */
    public function disponibilidad(Actividad $actividad, string $fecha): array
    {
        return $this->horariosDelDia($actividad, $fecha)
            ->map(fn (Horario $h) => [
                'horario_id' => $h->id,
                'horario' => $h->hora,
                'disponibles' => $this->lugaresDisponibles($h, $fecha),
            ])
            ->values()
            ->all();
    }

    /**
     * Crea la reserva y aparta el lugar 24 horas.
     *
     * @throws SinCupoException
     */
    public function crear(Horario $horario, User $cliente, array $datos): Reserva
    {
        return DB::transaction(function () use ($horario, $cliente, $datos) {
            $disponibles = $this->lugaresDisponibles($horario, $datos['fecha']);

            if ($datos['personas'] > $disponibles) {
                throw new SinCupoException($disponibles);
            }

            $reserva = Reserva::create([
                'usuario_id' => $cliente->id,
                'horario_id' => $horario->id,
                'fecha' => $datos['fecha'],
                'cantidad_personas' => $datos['personas'],
                'precio_unitario' => $horario->actividad->precio,
                'apartado_hasta' => now()->addHours(self::HORAS_APARTADO),
            ]);

            $reserva->update(['folio' => 'VO-'.(1000 + $reserva->id)]);

            return $reserva;
        });
    }

    /** Registra un pago nuevo con el comprobante; queda en revisión. */
    public function adjuntarComprobante(Reserva $reserva, UploadedFile $archivo): Pago
    {
        $pago = $reserva->pagos()->create([
            'monto' => $reserva->total,
            'comprobante_ruta' => $archivo->store('comprobantes', self::DISCO_COMPROBANTES),
            'comprobante_nombre' => mb_substr($archivo->getClientOriginalName(), 0, 150),
            'estado_pago_id' => EstadoPago::EN_REVISION,
        ]);

        // TODO: enviar correo de "recibimos tu comprobante".
        return $pago;
    }

    public function confirmarPago(Reserva $reserva, User $admin): void
    {
        $reserva->ultimoPago->update([
            'estado_pago_id' => EstadoPago::APROBADO,
            'motivo_rechazo_id' => null,
            'revisado_por' => $admin->id,
            'revisado_en' => now(),
        ]);
        // TODO: enviar correo de confirmación al cliente.
    }

    public function rechazarPago(Reserva $reserva, User $admin, int $motivoId): void
    {
        $reserva->ultimoPago->update([
            'estado_pago_id' => EstadoPago::RECHAZADO,
            'motivo_rechazo_id' => $motivoId,
            'revisado_por' => $admin->id,
            'revisado_en' => now(),
        ]);
        // TODO: enviar correo con el motivo del rechazo.
    }

    /** "Mi reserva": el correo se compara con el de la cuenta que reservó. */
    public function buscarPorFolioYCorreo(string $folio, string $correo): ?Reserva
    {
        return Reserva::where('folio', strtoupper(trim($folio)))
            ->whereHas('cliente', fn ($q) => $q->whereRaw('LOWER(email) = ?', [mb_strtolower(trim($correo))]))
            ->first();
    }
}
