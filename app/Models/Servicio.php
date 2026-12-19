<?php

namespace App\Models;

use App\Enums\CategoriaActividad;
use App\Enums\EstadoReserva;
use App\Models\Concerns\TieneImagen;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Servicio extends Model
{
    use HasFactory, TieneImagen;

    protected $fillable = [
        'nombre', 'slug', 'categoria', 'duracion', 'precio', 'cupo',
        'horarios', 'descripcion', 'requisitos', 'imagen', 'activo', 'orden',
    ];

    protected function casts(): array
    {
        return [
            'categoria' => CategoriaActividad::class,
            'horarios' => 'array',
            'precio' => 'decimal:2',
            'activo' => 'boolean',
        ];
    }

    public function reservas(): HasMany
    {
        return $this->hasMany(Reserva::class);
    }

    public function resenas(): HasMany
    {
        return $this->hasMany(Resena::class);
    }

    #[Scope]
    protected function activos(Builder $query): void
    {
        $query->where('activo', true)->orderBy('orden')->orderBy('id');
    }

    /** URL de la foto: la propia o la de su categoría. */
    protected function imagenUrl(): Attribute
    {
        return Attribute::get(fn () => $this->urlDeImagen($this->imagen ?: $this->categoria->imagenPorDefecto()));
    }

    public function tieneReservasActivas(): bool
    {
        return $this->reservas()->whereIn('estado', EstadoReserva::ocupanCupo())->exists();
    }
}
