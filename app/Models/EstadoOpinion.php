<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstadoOpinion extends Model
{
    public const EN_REVISION = 1;
    public const PUBLICADA = 2;
    public const OCULTA = 3;

    protected $table = 'estados_opinion';
    public $timestamps = false;
}
