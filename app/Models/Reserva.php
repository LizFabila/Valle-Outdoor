<?php

namespace App\Models;

use App\Enums\EstadoReserva;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reserva extends Model
{
    use HasFactory;

    protected $fillable = [
        'folio', 'servicio_id', 'user_id', 'fecha', 'horario', 'personas', 'total',
        'nombre', 'correo', 'telefono', 'estado',
        'comprobante_ruta', 'comprobante_nombre', 'motivo_rechazo',
        'apartado_hasta', 'validada_en', 'validada_por',
    ];

    protected function casts(): array
    {
        return [
            'estado' => EstadoReserva::class,
            'fecha' => 'date',
            'total' => 'decimal:2',
            'apartado_hasta' => 'datetime',
            'validada_en' => 'datetime',
        ];
    }

    /** Las URLs usan el folio (VO-1041) en lugar del id. */
    public function getRouteKeyName(): string
    {
        return 'folio';
    }

    public function servicio(): BelongsTo
    {
        return $this->belongsTo(Servicio::class);
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function validador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validada_por');
    }

    public function tieneComprobante(): bool
    {
        return filled($this->comprobante_ruta);
    }

    public function comprobanteEsImagen(): bool
    {
        return $this->tieneComprobante()
            && in_array(strtolower(pathinfo($this->comprobante_ruta, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp'], true);
    }
}
