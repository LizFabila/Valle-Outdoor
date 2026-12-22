<?php

namespace App\Models;

use App\Models\Concerns\TieneImagen;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FotoGaleria extends Model
{
    use TieneImagen;

    /** Nombre que se muestra cuando la foto no es de una actividad. */
    public const SIN_CATEGORIA = 'El equipo';

    protected $table = 'fotos_galeria';

    protected $fillable = ['categoria_id', 'subida_por', 'ruta', 'descripcion', 'visible', 'orden'];

    protected function casts(): array
    {
        return ['visible' => 'boolean'];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function autor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'subida_por');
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

    protected function categoriaNombre(): Attribute
    {
        return Attribute::get(fn () => $this->categoria?->nombre ?? self::SIN_CATEGORIA);
    }
}
