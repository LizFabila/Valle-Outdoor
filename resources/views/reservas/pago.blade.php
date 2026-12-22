@extends('layouts.app')

@section('titulo', 'Pago de la reserva '.$reserva->folio)

@push('estilos')
    <link rel="stylesheet" href="{{ asset('css/reserva.css') }}">
@endpush

@section('contenido')
<section class="pagina-reserva">
    <div class="fondo" style="background-image:url('{{ $reserva->actividad->imagen_url }}')"></div>

    <div class="modal">
        <div class="modal-cab">
            <div class="img" style="background-image:url('{{ $reserva->actividad->imagen_url }}')"></div>
            <small>Reservar</small>
            <h3>{{ $reserva->actividad->nombre }}</h3>
        </div>

        <div class="modal-cuerpo">
            @include('reservas.partials._pasos', ['paso' => 2])

            @if ($reserva->estado === \App\Enums\EstadoReserva::Rechazada)
                <div class="alerta"><b>Tu pago anterior fue rechazado:</b> {{ $reserva->motivo_rechazo }}</div>
            @endif

            <p style="margin-bottom:1rem">Haz un depósito o transferencia por el total y sube tu comprobante. Tu lugar queda <b class="lima">apartado 24 horas</b>.</p>

            <div class="datos-banco">
                <span>Banco</span><b>{{ config('valle.banco.nombre') }}</b>
                <span>Titular</span><b>{{ config('valle.banco.titular') }}</b>
                <span>CLABE</span><b>{{ config('valle.banco.clabe') }}</b>
                <span>Concepto</span><b>{{ $reserva->folio }}</b>
                <span>Total</span><b class="lima" style="font:700 1.3rem var(--display)">{{ pesos($reserva->total) }}</b>
            </div>

            <form method="POST" action="{{ $accion }}" enctype="multipart/form-data" data-comprobante>
                @csrf
                @include('reservas.partials._subir-comprobante')
                <div class="acciones-modal">
                    <a href="{{ $urlDespues }}" class="btn btn-linea">Subir comprobante después</a>
                    <button class="btn btn-acc" type="submit" data-enviar disabled>Enviar comprobante <span class="flecha">→</span></button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection

@push('scripts')
    <script src="{{ asset('js/reserva.js') }}" defer></script>
@endpush
