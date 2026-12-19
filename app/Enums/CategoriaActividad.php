<?php

namespace App\Enums;

enum CategoriaActividad: string
{
    case Rapel = 'rapel';
    case Senderismo = 'senderismo';
    case Parapente = 'parapente';
    case Escalada = 'escalada';
    case Kayak = 'kayak';

    public function etiqueta(): string
    {
        return ucfirst($this->value);
    }

    /** Foto por defecto cuando el servicio no tiene imagen propia. */
    public function imagenPorDefecto(): string
    {
        return match ($this) {
            self::Senderismo => 'img/actividades/bosque.jpg',
            default => 'img/actividades/'.$this->value.'.jpg',
        };
    }

    public static function opciones(): array
    {
        return array_combine(
            array_column(self::cases(), 'value'),
            array_map(fn (self $c) => $c->etiqueta(), self::cases())
        );
    }
}
