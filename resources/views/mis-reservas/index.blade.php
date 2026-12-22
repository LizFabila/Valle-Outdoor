@extends('layouts.app')

@section('titulo', 'Mis reservas')

@push('estilos')
    <link rel="stylesheet" href="{{ asset('css/reserva.css') }}">
@endpush

@section('contenido')
<section class="pagina">
    <div class="contenedor consulta">
        <div class="etiqueta-seccion">Hola, {{ auth()->user()->nombre }}</div>
        <h2 class="titulo">Mis <span class="lima">reservas</span></h2>

        @forelse ($reservas as $reserva)
            <a href="{{ $reserva->url_detalle }}" class="fila-reserva">
                <div class="img" style="background-image:url('{{ $reserva->actividad->imagen_url }}')"></div>
                <div class="datos">
                    <b>{{ $reserva->actividad->nombre }}</b>
                    <small>{{ $reserva->folio }} · {{ $reserva->fecha->translatedFormat('d \d\e F Y') }}, {{ $reserva->hora }} · {{ $reserva->cantidad_personas }} {{ $reserva->cantidad_personas === 1 ? 'persona' : 'personas' }}</small>
                </div>
                <x-estado-reserva :estado="$reserva->estado" />
            </a>
        @empty
            <div class="panel" style="margin-top:2rem;text-align:center">
                <p>Aún no tienes reservas.</p>
                <a href="{{ route('actividades') }}" class="btn btn-acc" style="margin-top:1.2rem">Ver actividades <span class="flecha">→</span></a>
            </div>
        @endforelse
    </div>
</section>
@endsection
