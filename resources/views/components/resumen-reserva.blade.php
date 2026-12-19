@props(['reserva'])
<div {{ $attributes->class('resumen') }}>
    {{ $slot }}
    <div class="fila"><span>Actividad</span><span>{{ $reserva->servicio->nombre }}</span></div>
    <div class="fila"><span>Fecha</span><span>{{ $reserva->fecha->translatedFormat('D j \d\e M') }} · {{ $reserva->horario }}</span></div>
    <div class="fila"><span>Personas</span><span>{{ $reserva->personas }}</span></div>
    <div class="fila total"><span>Total</span><span>{{ pesos($reserva->total) }}</span></div>
</div>
