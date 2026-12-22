<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Un comprobante subido por el cliente y su revisión. */
class Pago extends Model
{
    protected $fillable = [
        'reserva_id', 'monto', 'referencia', 'comprobante_ruta', 'comprobante_nombre',
        'estado_pago_id', 'motivo_rechazo_id', 'revisado_por', 'revisado_en',
    ];

    protected function casts(): array
    {
        return ['monto' => 'decimal:2', 'revisado_en' => 'datetime'];
    }

    public function reserva(): BelongsTo
    {
        return $this->belongsTo(Reserva::class);
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(EstadoPago::class, 'estado_pago_id');
    }

    public function motivo(): BelongsTo
    {
        return $this->belongsTo(MotivoRechazo::class, 'motivo_rechazo_id');
    }

    public function revisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'revisado_por');
    }

    public function esImagen(): bool
    {
        return in_array(strtolower(pathinfo($this->comprobante_ruta, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp'], true);
    }
}
