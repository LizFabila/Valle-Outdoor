<?php

namespace App\Models;

use App\Models\Concerns\TieneImagen;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FotoGaleria extends Model
{
    use HasFactory, TieneImagen;

    protected $table = 'fotos_galeria';

    protected $fillable = ['ruta', 'descripcion', 'categoria', 'visible', 'orden'];

    public const CATEGORIAS = ['Rapel', 'Senderismo', 'Parapente', 'Escalada', 'Kayak', 'El equipo'];

    protected function casts(): array
    {
        return ['visible' => 'boolean'];
    }

    #[Scope]
    protected function ordenadas(Builder $query): void
    {
        $query->orderBy('orden')->orderByDesc('id');
    }

    #[Scope]
    protected function visibles(Builder $query): void
    {
        $query->where('visible', true);
    }

    protected function url(): Attribute
    {
        return Attribute::get(fn () => $this->urlDeImagen($this->ruta));
    }
}
