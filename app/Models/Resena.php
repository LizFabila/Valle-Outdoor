<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Resena extends Model
{
    use HasFactory;

    protected $table = 'resenas';

    protected $fillable = ['reserva_id', 'servicio_id', 'nombre', 'estrellas', 'comentario', 'publicada'];

    protected function casts(): array
    {
        return ['publicada' => 'boolean', 'estrellas' => 'integer'];
    }

    public function servicio(): BelongsTo
    {
        return $this->belongsTo(Servicio::class);
    }

    public function reserva(): BelongsTo
    {
        return $this->belongsTo(Reserva::class);
    }

    #[Scope]
    protected function publicadas(Builder $query): void
    {
        $query->where('publicada', true)->latest();
    }

    public function iniciales(): string
    {
        return Str::of($this->nombre)->explode(' ')->map(fn ($p) => Str::substr($p, 0, 1))->take(2)->implode('');
    }
}
