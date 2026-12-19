<?php

namespace App\Exceptions;

use RuntimeException;

class SinCupoException extends RuntimeException
{
    public function __construct(public readonly int $disponibles)
    {
        parent::__construct("Solo quedan {$disponibles} lugares en ese horario.");
    }
}
