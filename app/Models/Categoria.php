<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends Model
{
    public $timestamps = false;
    protected $fillable = ['nombre', 'slug'];

    public function actividades(): HasMany
    {
        return $this->hasMany(Actividad::class);
    }

    /** Foto por defecto de las actividades que no suben una propia. */
    public function imagenPorDefecto(): string
    {
        return $this->slug === 'senderismo' ? 'img/actividades/bosque.jpg' : 'img/actividades/'.$this->slug.'.jpg';
    }
}
