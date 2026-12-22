<?php

namespace App\Exceptions;

use RuntimeException;

class ActividadConReservasException extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('Esta actividad tiene reservas activas: ocúltala en lugar de borrarla.');
    }
}
