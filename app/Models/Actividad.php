<?php

namespace App\Models;

use App\Models\Concerns\TieneImagen;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Actividad extends Model
{
    use TieneImagen;

    protected $table = 'actividades';

    protected $fillable = [
        'categoria_id', 'zona_id', 'nombre', 'slug', 'descripcion',
        'duracion_min', 'precio', 'cupo_maximo', 'imagen', 'activa', 'orden',
    ];

    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'activa' => 'boolean',
            'duracion_min' => 'integer',
            'cupo_maximo' => 'integer',
        ];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function zona(): BelongsTo
    {
        return $this->belongsTo(Zona::class);
    }

    public function requisitos(): BelongsToMany
    {
        return $this->belongsToMany(Requisito::class, 'actividad_requisito');
    }

    public function horarios(): HasMany
    {
        return $this->hasMany(Horario::class)->orderBy('dia_semana_id')->orderBy('hora_inicio');
    }

    public function reservas(): HasManyThrough
    {
        return $this->hasManyThrough(Reserva::class, Horario::class);
    }

    public function opiniones(): HasMany
    {
        return $this->hasMany(Opinion::class);
    }

    #[Scope]
    protected function activas(Builder $query): void
    {
        $query->where('activa', true)->orderBy('orden')->orderBy('id');
    }

    /** URL de la foto: la propia o la de su categoría. */
    protected function imagenUrl(): Attribute
    {
        return Attribute::get(fn () => $this->urlDeImagen($this->imagen ?: $this->categoria?->imagenPorDefecto()));
    }

    /** 120 -> "2 h", 90 -> "1 h 30 min" */
    protected function duracion(): Attribute
    {
        return Attribute::get(function () {
            $h = intdiv($this->duracion_min, 60);
            $m = $this->duracion_min % 60;

            return trim(($h ? "{$h} h " : '').($m ? "{$m} min" : ''));
        });
    }

    /** Horas distintas en que sale, sin importar el día: ["08:00", "11:00"]. */
    protected function horas(): Attribute
    {
        return Attribute::get(fn () => $this->horarios->where('activo', true)->map->hora->unique()->sort()->values()->all());
    }

    /** Días en que sale: "Sáb y Dom", "Lun a Dom"... */
    protected function diasTexto(): Attribute
    {
        return Attribute::get(function () {
            $dias = $this->horarios->where('activo', true)->pluck('dia_semana_id')->unique()->sort()->values();
            if ($dias->count() === 7) {
                return 'Todos los días';
            }
            $nombres = DiaSemana::whereIn('id', $dias)->orderBy('id')->get()->map->abreviatura();

            return $nombres->count() > 1 ? $nombres->slice(0, -1)->implode(', ').' y '.$nombres->last() : $nombres->implode('');
        });
    }

    /** Requisitos en una sola línea para las vistas. */
    protected function requisitosTexto(): Attribute
    {
        return Attribute::get(fn () => $this->requisitos->pluck('descripcion')->implode('. '));
    }

    public function tieneReservasActivas(): bool
    {
        return $this->reservas()->ocupanCupo()->exists();
    }
}
