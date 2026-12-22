@extends('layouts.app')

@section('titulo', $actividad->nombre)

@push('estilos')
    <link rel="stylesheet" href="{{ asset('css/reserva.css') }}">
@endpush

@section('contenido')
<section class="pagina-reserva">
    <div class="fondo" style="background-image:url('{{ $actividad->imagen_url }}')"></div>

    <div class="modal modal-detalle">
        <div class="modal-cab">
            <div class="img" style="background-image:url('{{ $actividad->imagen_url }}')"></div>
            <h3>{{ $actividad->nombre }}</h3>
            <a href="{{ route('actividades') }}" class="volver" aria-label="Volver al catálogo">&times;</a>
        </div>

        <div class="modal-cuerpo">
            <ul class="datos-actividad">
                <li><span class="ico" aria-hidden="true">⏱</span><div><small>Duración</small><b>{{ $actividad->duracion }}</b></div></li>
                <li><span class="ico" aria-hidden="true">👥</span><div><small>Cupo por salida</small><b>Hasta {{ $actividad->cupo_maximo }} personas</b></div></li>
                <li><span class="ico" aria-hidden="true">📍</span><div><small>Punto de encuentro</small><b>{{ $actividad->zona?->nombre ?? 'Valle de Bravo' }}, Estado de México</b></div></li>
                <li><span class="ico" aria-hidden="true">🕒</span><div><small>Horarios</small><b>{{ $actividad->dias_texto }} · {{ implode(' · ', $actividad->horas) }}</b></div></li>
                <li><span class="ico" aria-hidden="true">💵</span><div><small>Precio por persona</small><b>{{ pesos($actividad->precio, false) }}</b></div></li>
            </ul>

            <div class="seccion-detalle">
                <h4>Qué vas a vivir</h4>
                <p>{{ $actividad->descripcion }}</p>
            </div>

            <div class="seccion-detalle">
                <h4>Incluye</h4>
                <ul class="lista-ticks">
                    <li>Guía certificado</li>
                    <li>Equipo de seguridad y arnés o chaleco según la actividad</li>
                    <li>Seguro de accidentes durante el recorrido</li>
                </ul>
            </div>

            @if ($actividad->requisitos->isNotEmpty())
                <div class="seccion-detalle">
                    <h4>Requisitos y recomendaciones</h4>
                    <p>{{ $actividad->requisitos_texto }}</p>
                    <ul class="lista-ticks">
                        <li>Llega 20 minutos antes del horario que elegiste</li>
                        <li>Ropa cómoda, bloqueador solar y agua</li>
                        <li>La actividad puede moverse por clima; te avisamos por correo</li>
                    </ul>
                </div>
            @endif

            <div class="seccion-detalle">
                <h4>Próxima salida{{ $fechaDisponibilidad ? ': '.\Illuminate\Support\Carbon::parse($fechaDisponibilidad)->translatedFormat('l j \d\e F') : '' }}</h4>
                <div class="horarios-chips">
                    @foreach ($disponibilidadHoy as $h)
                        <span class="chip @if ($h['disponibles'] <= 0) chip-agotado @endif">
                            {{ $h['horario'] }}
                            <small>{{ $h['disponibles'] > 0 ? $h['disponibles'].' lugares' : 'agotado' }}</small>
                        </span>
                    @endforeach
                </div>
            </div>

            <div class="acciones-modal">
                <a href="{{ route('actividades') }}" class="btn btn-linea">Ver otras actividades</a>
                @auth
                    @if (! auth()->user()->esAdmin())
                        <a href="{{ route('reservas.create', $actividad) }}" class="btn btn-acc">Reservar <span class="flecha">→</span></a>
                    @endif
                @else
                    <a href="{{ route('reservas.create', $actividad) }}" class="btn btn-acc">Reservar <span class="flecha">→</span></a>
                @endauth
            </div>
        </div>
    </div>
</section>
@endsection
