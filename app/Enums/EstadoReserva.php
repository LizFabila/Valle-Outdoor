<?php

namespace App\Enums;

enum EstadoReserva: string
{
    case PendientePago = 'pendiente_pago';
    case PendienteValidacion = 'pendiente_validacion';
    case Confirmada = 'confirmada';
    case Rechazada = 'rechazada';

    public function etiqueta(): string
    {
        return match ($this) {
            self::PendientePago => 'Apartada, sin comprobante',
            self::PendienteValidacion => 'Pendiente de validación',
            self::Confirmada => 'Confirmada',
            self::Rechazada => 'Pago rechazado',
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
