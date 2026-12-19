<?php

namespace App\Exceptions;

use RuntimeException;

class ServicioConReservasException extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('Este servicio tiene reservas activas: ocúltalo en lugar de borrarlo.');
    }
}
