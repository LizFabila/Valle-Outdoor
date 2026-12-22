<?php

namespace App\Models;

use App\Enums\EstadoReserva;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Reserva extends Model
{
    protected $fillable = [
        'folio', 'usuario_id', 'horario_id', 'fecha', 'cantidad_personas',
        'precio_unitario', 'apartado_hasta', 'cancelada_en',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'precio_unitario' => 'decimal:2',
            'cantidad_personas' => 'integer',
            'apartado_hasta' => 'datetime',
            'cancelada_en' => 'datetime',
        ];
    }

    /** Las URLs usan el folio (VO-1041) en lugar del id. */
    public function getRouteKeyName(): string
    {
        return 'folio';
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function horario(): BelongsTo
    {
        return $this->belongsTo(Horario::class);
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class)->latest('id');
    }

    /** El comprobante más reciente: de él sale el estado de la reserva. */
    public function ultimoPago(): HasOne
    {
        return $this->hasOne(Pago::class)->latestOfMany();
    }

    /** Carga lo que casi todas las vistas necesitan en una sola consulta. */
    public function scopeConDetalle(Builder $q): void
    {
        $q->with(['horario.actividad.categoria', 'horario.dia', 'cliente', 'ultimoPago.motivo', 'ultimoPago.revisor']);
    }

    /** Subconsulta con el estado del último pago de cada reserva. */
    public static function sqlEstadoUltimoPago(): string
    {
        return '(SELECT p.estado_pago_id FROM pagos p WHERE p.reserva_id = reservas.id ORDER BY p.id DESC LIMIT 1)';
    }

    /** Filtra por estado calculado, directamente en SQL. */
    public function scopeEnEstado(Builder $q, EstadoReserva $estado): void
    {
        if ($estado === EstadoReserva::Cancelada) {
            $q->whereNotNull('reservas.cancelada_en');

            return;
        }

        $sub = self::sqlEstadoUltimoPago();
        $q->whereNull('reservas.cancelada_en');

        match ($estado) {
            EstadoReserva::Confirmada => $q->whereRaw("$sub = ?", [EstadoPago::APROBADO]),
            EstadoReserva::PendienteValidacion => $q->whereRaw("$sub = ?", [EstadoPago::EN_REVISION]),
            EstadoReserva::Rechazada => $q->whereRaw("$sub = ?", [EstadoPago::RECHAZADO]),
            EstadoReserva::PendientePago => $q->whereRaw("$sub IS NULL")->where('reservas.apartado_hasta', '>', now()),
            EstadoReserva::Vencida => $q->whereRaw("$sub IS NULL")->where('reservas.apartado_hasta', '<=', now()),
        };
    }

    /** Reservas que apartan lugar: en revisión, confirmadas o apartadas sin vencer. */
    public function scopeOcupanCupo(Builder $q): void
    {
        $sub = self::sqlEstadoUltimoPago();
        $q->whereNull('reservas.cancelada_en')->where(function ($w) use ($sub) {
            $w->whereRaw("$sub IN (?, ?)", [EstadoPago::EN_REVISION, EstadoPago::APROBADO])
                ->orWhere(fn ($x) => $x->whereRaw("$sub IS NULL")->where('reservas.apartado_hasta', '>', now()));
        });
    }

    // ----- Datos calculados (no se guardan en la tabla) -----

    protected function actividad(): Attribute
    {
        return Attribute::get(fn () => $this->horario?->actividad);
    }

    protected function hora(): Attribute
    {
        return Attribute::get(fn () => $this->horario?->hora);
    }

    protected function total(): Attribute
    {
        return Attribute::get(fn () => round((float) $this->precio_unitario * $this->cantidad_personas, 2));
    }

    protected function estado(): Attribute
    {
        return Attribute::get(fn () => EstadoReserva::deReserva($this));
    }

    protected function motivoRechazo(): Attribute
    {
        return Attribute::get(fn () => $this->ultimoPago?->estado_pago_id === EstadoPago::RECHAZADO
            ? $this->ultimoPago->motivo?->descripcion : null);
    }
}
