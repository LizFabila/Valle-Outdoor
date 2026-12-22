<?php

namespace App\Enums;

use App\Models\EstadoPago;
use App\Models\Reserva;

/**
 * Estado de una reserva. No se guarda en la tabla: se deduce del último pago
 * y de la fecha límite del apartado (ver deReserva()).
 */
enum EstadoReserva: string
{
    case PendientePago = 'pendiente_pago';
    case PendienteValidacion = 'pendiente_validacion';
    case Confirmada = 'confirmada';
    case Rechazada = 'rechazada';
    case Vencida = 'vencida';
    case Cancelada = 'cancelada';

    public static function deReserva(Reserva $reserva): self
    {
        if ($reserva->cancelada_en) {
            return self::Cancelada;
        }

        return match ($reserva->ultimoPago?->estado_pago_id) {
            EstadoPago::APROBADO => self::Confirmada,
            EstadoPago::EN_REVISION => self::PendienteValidacion,
            EstadoPago::RECHAZADO => self::Rechazada,
            default => $reserva->apartado_hasta?->isPast() ? self::Vencida : self::PendientePago,
        };
    }

    public function etiqueta(): string
    {
        return match ($this) {
            self::PendientePago => 'Apartada, sin comprobante',
            self::PendienteValidacion => 'Pendiente de validación',
            self::Confirmada => 'Confirmada',
            self::Rechazada => 'Pago rechazado',
            self::Vencida => 'Apartado vencido',
            self::Cancelada => 'Cancelada',
        };
    }

    /** Estados que ocupan lugar en un horario. */
    public static function ocupanCupo(): array
    {
        return [self::PendientePago->value, self::PendienteValidacion->value, self::Confirmada->value];
    }

    /** Estados en los que el cliente puede (re)subir comprobante. */
    public function aceptaComprobante(): bool
    {
        return in_array($this, [self::PendientePago, self::Rechazada], true);
    }
}
