<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiaSemana extends Model
{
    protected $table = 'dias_semana';
    public $timestamps = false;
    public $incrementing = false;
    protected $fillable = ['id', 'nombre'];

    /** "Sábado" -> "Sáb" */
    public function abreviatura(): string
    {
        return mb_substr($this->nombre, 0, 3);
    }
}
