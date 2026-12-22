<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Opinion extends Model
{
    protected $table = 'opiniones';

    protected $fillable = [
        'actividad_id', 'nombre', 'email', 'calificacion', 'comentario',
        'foto', 'estado_opinion_id', 'respuesta', 'respondida_en',
    ];

    protected function casts(): array
    {
        return ['calificacion' => 'integer', 'respondida_en' => 'datetime'];
    }

    public function actividad(): BelongsTo
    {
        return $this->belongsTo(Actividad::class);
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(EstadoOpinion::class, 'estado_opinion_id');
    }

    /** Para la vista pública: solo las aprobadas. */
    #[Scope]
    protected function publicadas(Builder $query): void
    {
        $query->where('estado_opinion_id', EstadoOpinion::PUBLICADA)->latest();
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
