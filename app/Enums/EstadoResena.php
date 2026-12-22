<?php

namespace App\Enums;

enum EstadoResena: string
{
    case EnRevision = 'en_revision';
    case Publicada = 'publicada';
    case Oculta = 'oculta';

    public function etiqueta(): string
    {
        return match ($this) {
            self::EnRevision => 'En revisión',
            self::Publicada => 'Publicada',
            self::Oculta => 'Oculta',
        };
    }
}
