<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstadoPago extends Model
{
    public const EN_REVISION = 1;
    public const APROBADO = 2;
    public const RECHAZADO = 3;

    protected $table = 'estados_pago';
    public $timestamps = false;
}
