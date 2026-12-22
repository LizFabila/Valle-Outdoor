@extends('layouts.app')

@section('titulo', 'Reserva '.$reserva->folio)

@php
    use App\Enums\EstadoReserva;
    $estado = $reserva->estado;
    $pasos = [
        ['Reserva creada', true],
        ['Comprobante enviado', $estado !== EstadoReserva::PendientePago],
        ['Pago validado', $estado === EstadoReserva::Confirmada],
    ];
    $actual = match ($estado) {
        EstadoReserva::PendientePago => 1,
        EstadoReserva::PendienteValidacion => 2,
        default => -1,
    };
@endphp

@push('estilos')
    <link rel="stylesheet" href="{{ asset('css/reserva.css') }}">
@endpush

@section('contenido')
<section class="pagina-reserva">
    <div class="fondo" style="background-image:url('{{ $reserva->actividad->imagen_url }}')"></div>

    <div class="modal">
        <div class="modal-cab">
            <div class="img" style="background-image:url('{{ $reserva->actividad->imagen_url }}')"></div>
            <small>{{ session('recien_enviado') ? 'Reservar' : 'Mi reserva' }}</small>
            <h3>{{ $reserva->actividad->nombre }}</h3>
            <a href="{{ route('actividades') }}" class="volver" aria-label="Ir al inicio">&times;</a>
        </div>

        <div class="modal-cuerpo">
            @if (session('recien_enviado') || $estado === EstadoReserva::PendientePago)
                @include('reservas.partials._pasos', ['paso' => 3])
            @endif

            <div class="confirmacion">
                @if ($estado === EstadoReserva::Rechazada)
                    {{-- Signo de alerta: el pago necesita otra revisión --}}
                    <svg class="icono-ok" viewBox="0 0 76 76" aria-hidden="true"><circle cx="38" cy="38" r="36" fill="none" stroke="#12303A" stroke-width="2"/><path d="M38 22v22" stroke="#B3261E" stroke-width="5" stroke-linecap="round"/><circle cx="38" cy="53" r="3.2" fill="#B3261E"/></svg>
                @else
                    <svg class="icono-ok" viewBox="0 0 76 76" aria-hidden="true"><circle cx="38" cy="38" r="36" fill="none" stroke="#317E32" stroke-width="2"/><path d="M24 39l10 10 19-21" stroke="#A8E05F" stroke-width="4" fill="none" stroke-linecap="round"/></svg>
                @endif
                <h3 style="font-size:1.8rem">
                    @switch($estado)
                        @case(EstadoReserva::PendientePago) Tu lugar está apartado @break
                        @case(EstadoReserva::PendienteValidacion) Recibimos tu comprobante @break
                        @case(EstadoReserva::Confirmada) ¡Tu reserva está confirmada! @break
                        @default Revisa tu pago
                    @endswitch
                </h3>
                <p style="color:var(--gris);margin-top:.6rem">Tu folio es</p>
                <div class="folio">{{ $reserva->folio }}</div>
                <x-estado-reserva :estado="$estado" />

                <x-resumen-reserva :reserva="$reserva" style="text-align:left;max-width:460px;margin:1.6rem auto" />
            </div>

            <ul class="linea-tiempo" style="max-width:460px;margin:0 auto">
                @foreach ($pasos as $i => [$texto, $hecho])
                    <li @class(['ok' => $hecho, 'ahora' => ! $hecho && $i === $actual])>{{ $texto }}{{ ! $hecho && $i === $actual ? ' · en proceso' : '' }}</li>
                @endforeach
            </ul>

            <div style="max-width:460px;margin:0 auto">
                @switch($estado)
                    @case(EstadoReserva::PendienteValidacion)
                        <p class="aviso">Validaremos tu pago en un máximo de 12 horas hábiles. Te avisaremos a <b>{{ $reserva->cliente->email }}</b>.</p>
                        @break
                    @case(EstadoReserva::Confirmada)
                        <p class="aviso">Preséntate 15 minutos antes con identificación. ¡Nos vemos en el valle!</p>
                        @break
                    @case(EstadoReserva::PendientePago)
                        <p class="aviso">Tienes hasta el <b>{{ $reserva->apartado_hasta?->translatedFormat('j \d\e F, H:i') }}</b> para subir tu comprobante. Si no lo recibimos, el lugar se libera.</p>
                        @break
                    @case(EstadoReserva::Rechazada)
                        <p class="aviso"><b>Motivo:</b> {{ $reserva->motivo_rechazo }} Sube un nuevo comprobante para continuar.</p>
                        @break
                @endswitch

                @if ($estado->aceptaComprobante())
                    <form method="POST" action="{{ $accionComprobante }}" enctype="multipart/form-data" data-comprobante style="margin-top:1rem">
                        @csrf
                        @include('reservas.partials._subir-comprobante')
                        <div class="acciones-modal" style="justify-content:flex-end">
                            <button class="btn btn-acc" type="submit" data-enviar disabled>Enviar comprobante <span class="flecha">→</span></button>
                        </div>
                    </form>
                @else
                    <div class="acciones-modal" style="justify-content:center"><a href="{{ route('actividades') }}" class="btn btn-acc">Listo</a></div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
    <script src="{{ asset('js/reserva.js') }}" defer></script>
@endpush
