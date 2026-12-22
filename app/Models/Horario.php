<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/** Una salida semanal de una actividad: "Rapel, sábado, 08:00". */
class Horario extends Model
{
    public $timestamps = false;
    protected $fillable = ['actividad_id', 'dia_semana_id', 'hora_inicio', 'activo'];

    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }

    public function actividad(): BelongsTo
    {
        return $this->belongsTo(Actividad::class);
    }

    public function dia(): BelongsTo
    {
        return $this->belongsTo(DiaSemana::class, 'dia_semana_id');
    }

    public function reservas(): HasMany
    {
        return $this->hasMany(Reserva::class);
    }

    /** "08:00:00" -> "08:00" */
    protected function hora(): Attribute
    {
        return Attribute::get(fn () => substr((string) $this->hora_inicio, 0, 5));
    }

    /** Se calcula, no se guarda: hora de inicio + duración de la actividad. */
    protected function horaFin(): Attribute
    {
        return Attribute::get(fn () => Carbon::createFromFormat('H:i', $this->hora)
            ->addMinutes($this->actividad->duracion_min)->format('H:i'));
    }
}
