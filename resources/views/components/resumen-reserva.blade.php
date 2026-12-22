@props(['reserva'])
<div {{ $attributes->class('resumen') }}>
    {{ $slot }}
    <div class="fila"><span>Actividad</span><span>{{ $reserva->actividad->nombre }}</span></div>
    <div class="fila"><span>Fecha</span><span>{{ $reserva->fecha->translatedFormat('D j \d\e M') }} · {{ $reserva->hora }}</span></div>
    <div class="fila"><span>Personas</span><span>{{ $reserva->cantidad_personas }}</span></div>
    <div class="fila total"><span>Total</span><span>{{ pesos($reserva->total) }}</span></div>
</div>
