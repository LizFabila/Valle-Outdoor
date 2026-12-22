<?php

namespace App\Models;

use App\Enums\EstadoResena;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Resena extends Model
{
    use HasFactory;

    protected $table = 'resenas';

    protected $fillable = [
        'reserva_id', 'servicio_id', 'nombre', 'email', 'estrellas',
        'comentario', 'foto', 'publicada', 'estado', 'respuesta', 'respondida_en',
    ];

    protected function casts(): array
    {
        return [
            'publicada' => 'boolean',
            'estrellas' => 'integer',
            'estado' => EstadoResena::class,
            'respondida_en' => 'datetime',
        ];
    }

    public function servicio(): BelongsTo
    {
        return $this->belongsTo(Servicio::class);
    }

    public function reserva(): BelongsTo
    {
        return $this->belongsTo(Reserva::class);
    }

    /** Scope para la vista pública: solo las reseñas aprobadas. */
    #[Scope]
    protected function publicadas(Builder $query): void
    {
        $query->where('estado', EstadoResena::Publicada->value)->latest();
    }

    public function urlFoto(): ?string
    {
        return $this->foto ? Storage::disk('public')->url($this->foto) : null;
    }

    public function iniciales(): string
    {
        return Str::of($this->nombre)->explode(' ')->map(fn ($p) => Str::substr($p, 0, 1))->take(2)->implode('');
    }
}
