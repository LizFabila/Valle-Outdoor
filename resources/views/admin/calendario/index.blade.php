@extends('layouts.admin')

@section('titulo', 'Calendario')

@push('estilos')
    <link rel="stylesheet" href="{{ asset('css/panel.css') }}">
@endpush

@php
    $diasSemana = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];
    $categorias = ['rapel' => 'Rapel', 'senderismo' => 'Senderismo', 'parapente' => 'Parapente', 'escalada' => 'Escalada', 'kayak' => 'Kayak'];
@endphp

@section('contenido')
    <div class="admin-cab">
        <div>
            <h2>Calendario de salidas</h2>
            <p>Qué días hay actividades. Toca un día para ver horarios, personas y folios.</p>
        </div>
        <div class="cal-nav">
            <a href="{{ route('admin.calendario', ['mes' => $calendario['anterior']]) }}" class="btn btn-linea btn-chico" aria-label="Mes anterior">‹</a>
            <b>{{ ucfirst($mes->translatedFormat('F Y')) }}</b>
            <a href="{{ route('admin.calendario', ['mes' => $calendario['siguiente']]) }}" class="btn btn-linea btn-chico" aria-label="Mes siguiente">›</a>
            @unless ($mes->isSameMonth(now()))
                <a href="{{ route('admin.calendario') }}" class="btn btn-acc btn-chico">Hoy</a>
            @endunless
        </div>
    </div>

    <div class="kpis kpis-cal">
        <div class="kpi"><span>Días con salidas</span><b>{{ $calendario['dias_con_salidas'] }}</b></div>
        <div class="kpi"><span>Salidas en el mes</span><b>{{ $calendario['total_salidas'] }}</b></div>
        <div class="kpi"><span>Personas en el mes</span><b>{{ $calendario['total_personas'] }}</b></div>
    </div>

    <section class="tarjeta-panel">
        <div class="cal-leyenda">
            @foreach ($categorias as $slug => $nombre)
                <span><i class="c-{{ $slug }}"></i>{{ $nombre }}</span>
            @endforeach
        </div>

        <div class="cal-y-detalle">
            <div class="calendario">
                @foreach ($diasSemana as $d)
                    <div class="cal-dia-nombre">{{ $d }}</div>
                @endforeach

                @foreach ($calendario['semanas'] as $semana)
                    @foreach ($semana as $dia)
                        @php
                            $n = $dia['salidas']->count();
                            $detalle = $dia['salidas']->map(fn ($s) => collect($s)->only(['actividad', 'categoria', 'hora', 'confirmadas', 'pendientes', 'cupo', 'folios']));
                        @endphp
                        <button type="button"
                                @class(['cal-dia', 'fuera' => ! $dia['del_mes'], 'hoy' => $dia['hoy'], 'pasado' => $dia['pasado'], 'con-salidas' => $n > 0])
                                data-fecha="{{ ucfirst($dia['fecha']->translatedFormat('l j \d\e F')) }}"
                                data-salidas='@json($detalle)'
                                @if ($n) aria-label="{{ $dia['fecha']->day }}: {{ $n }} {{ $n === 1 ? 'salida' : 'salidas' }}" @endif>
                            <span class="num">{{ $dia['fecha']->day }}</span>
                            @if ($n)
                                <span class="puntos">
                                    @foreach ($dia['salidas']->take(5) as $s)
                                        <i class="c-{{ $s['categoria'] }}"></i>
                                    @endforeach
                                </span>
                                <span class="resumen-dia">{{ $n }} {{ $n === 1 ? 'salida' : 'salidas' }}<br><small>{{ $dia['personas'] }} pers.</small></span>
                            @endif
                        </button>
                    @endforeach
                @endforeach
            </div>

            <div class="cal-detalle" aria-live="polite">
                <small class="etq">Detalle del día</small>
                <h4 id="cal-detalle-fecha">Elige un día</h4>
                <div id="cal-detalle-lista">
                    <p class="ayuda">Toca un día del calendario para ver sus salidas.</p>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/calendario.js') }}" defer></script>
@endpush
