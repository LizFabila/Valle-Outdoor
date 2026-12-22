@extends('layouts.admin')

@section('titulo', 'Resumen')

@push('estilos')
    <link rel="stylesheet" href="{{ asset('css/panel.css') }}">
@endpush

@php
    use App\Enums\EstadoReserva;

    // Variación de ingresos contra el mes anterior.
    $anterior = $indicadores['ingresos_mes_anterior'];
    $variacion = $anterior > 0 ? round(($indicadores['ingresos_mes'] - $anterior) * 100 / $anterior) : null;

    $maxIngreso = max(1, $ingresosPorMes->max('ingresos'));
    $totalEstados = max(1, $reservasPorEstado->sum('total'));

    // Dona: cada estado ocupa su porción del círculo (conic-gradient).
    $colores = [
        'confirmada' => 'var(--acc)',
        'pendiente_validacion' => 'var(--sol)',
        'pendiente_pago' => '#9DBFA6',
        'rechazada' => 'var(--peligro)',
        'vencida' => '#A9B6B1',
        'cancelada' => '#5E7C86',
    ];
    $acumulado = 0;
    $porciones = $reservasPorEstado->map(function ($f) use (&$acumulado, $totalEstados, $colores) {
        $desde = $acumulado;
        $acumulado += $f['total'] * 100 / $totalEstados;

        return $colores[$f['estado']->value].' '.round($desde, 2).'% '.round($acumulado, 2).'%';
    })->implode(', ');

    // Para resaltar la porción bajo el cursor (panel.js).
    $datosDona = $reservasPorEstado->map(fn ($f) => [
        'estado' => $f['estado']->value,
        'etiqueta' => $f['etiqueta'],
        'total' => $f['total'],
        'pct' => round($f['total'] * 100 / $totalEstados),
    ])->values();

@endphp

@section('contenido')
    <div class="admin-cab">
        <div>
            <h2>Resumen general</h2>
            <p>{{ ucfirst(now()->translatedFormat('l j \d\e F \d\e Y')) }} · así va Valle Outdoor.</p>
        </div>
        <div class="chips-panel">
            <a href="{{ route('admin.reservas.index') }}" class="chip-panel {{ $indicadores['por_validar'] ? 'alerta' : '' }}">
                Pagos por validar <b>{{ $indicadores['por_validar'] }}</b>
            </a>
            <a href="{{ route('admin.reservas.index', ['estado' => 'pendiente_pago']) }}" class="chip-panel">
                Esperando pago <b>{{ $indicadores['sin_comprobante'] }}</b>
            </a>
        </div>
    </div>

    {{-- ---------- Indicadores ---------- --}}
    <div class="kpis kpis-panel">
        <div class="kpi destacado">
            <span>Ingresos de {{ now()->translatedFormat('F') }}</span>
            <b>{{ pesos($indicadores['ingresos_mes'], false) }}</b>
            @if (! is_null($variacion))
                <small class="tendencia {{ $variacion >= 0 ? 'sube' : 'baja' }}">{{ $variacion >= 0 ? '▲' : '▼' }} {{ abs($variacion) }}% vs. mes anterior</small>
            @endif
        </div>
        <div class="kpi">
            <span>Solicitudes este mes</span>
            <b>{{ $indicadores['solicitudes_mes'] }}</b>
            <small>reservas creadas por clientes</small>
        </div>
        <div class="kpi">
            <span>Personas confirmadas</span>
            <b>{{ $indicadores['personas_mes'] }}</b>
            <small>con salida en {{ now()->translatedFormat('F') }}</small>
        </div>
        <div class="kpi">
            <span>Salidas en los próximos 7 días</span>
            <b>{{ $indicadores['salidas_semana'] }}</b>
            <small>reservas ya pagadas</small>
        </div>
    </div>

    {{-- ---------- Gráficas ---------- --}}
    <div class="panel-grid">
        <section class="tarjeta-panel">
            <header>
                <h3>Las más solicitadas</h3>
                <small>Porcentaje de todas las reservas (sin canceladas)</small>
            </header>
            @if ($masSolicitadas->isEmpty())
                <p class="vacio">Aún no hay reservas.</p>
            @else
                <div class="cilindros">
                    @foreach ($masSolicitadas as $a)
                        <div class="cilindro-col" tabindex="0" style="--alto: {{ max(6, $a['porcentaje'] * 100 / max(1, $masSolicitadas->max('porcentaje'))) }}%">
                            <span class="tip">{{ $a['solicitudes'] }} solicitudes<br>{{ $a['personas'] }} personas</span>
                            <span class="pct">{{ $a['porcentaje'] }}%</span>
                            <div class="cilindro c-{{ $a['categoria'] }}"></div>
                            <b>{{ $a['nombre'] }}</b>
                            <small>{{ $a['solicitudes'] }} solicitudes</small>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="tarjeta-panel">
            <header>
                <h3>Reservas por estado</h3>
                <small>{{ $totalEstados }} reservas registradas</small>
            </header>
            <div class="dona-caja">
                <div class="dona-wrap">
                <div class="dona-3d" aria-hidden="true" id="dona" data-porciones='@json($datosDona)'>
                    {{-- Capas apiladas: dan el grosor de la dona --}}
                    @for ($i = 10; $i >= 1; $i--)
                        <div class="capa sombra" style="--i: {{ $i }}; background: conic-gradient({{ $porciones }})"></div>
                    @endfor
                    <div class="capa" style="background: conic-gradient({{ $porciones }})"></div>
                </div>
                    <p class="dona-info" id="dona-info">Pasa el cursor sobre la dona</p>
                </div>
                <ul class="leyenda">
                    @foreach ($reservasPorEstado as $f)
                        <li data-estado="{{ $f['estado']->value }}">
                            <i style="background: {{ $colores[$f['estado']->value] }}"></i>
                            <span>{{ $f['etiqueta'] }}</span>
                            <b>{{ $f['total'] }}</b>
                            <small>{{ round($f['total'] * 100 / $totalEstados) }}%</small>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        <section class="tarjeta-panel ancho">
            <header>
                <h3>Ingresos por mes</h3>
                <small>Pagos aprobados en los últimos {{ $ingresosPorMes->count() }} meses · total histórico {{ pesos($indicadores['ingresos'], false) }}</small>
            </header>
            <div class="prismas">
                @foreach ($ingresosPorMes as $m)
                    <div @class(['prisma-col', 'actual' => $m['actual']]) tabindex="0" style="--alto: {{ max(3, $m['ingresos'] * 100 / $maxIngreso) }}%">
                        <span class="tip">{{ $m['mes'] }} {{ $m['anio'] }}<br>{{ pesos($m['ingresos'], false) }} · {{ $m['solicitudes'] }} solicitudes</span>
                        <span class="monto">{{ pesos($m['ingresos'], false) }}</span>
                        <div class="prisma"><i></i></div>
                        <b>{{ $m['mes'] }}</b>
                        <small>{{ $m['solicitudes'] }} solicitudes</small>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    {{-- ---------- Próximas salidas y accesos rápidos ---------- --}}
    <div class="panel-grid panel-grid-bajo">
        <section class="tarjeta-panel">
            <header>
                <h3>Próximas salidas confirmadas</h3>
                <small>Para preparar guías y equipo · <a href="{{ route('admin.calendario') }}">Ver calendario completo →</a></small>
            </header>
            <ul class="proximas">
                @forelse ($proximas as $r)
                    <li>
                        <div class="fecha-mini">
                            <b>{{ $r->fecha->day }}</b>
                            <small>{{ $r->fecha->translatedFormat('M') }}</small>
                        </div>
                        <div class="info">
                            <b>{{ $r->actividad->nombre }} · {{ $r->hora }}</b>
                            <small>{{ $r->cliente->nombre_completo }} · {{ $r->cantidad_personas }} {{ $r->cantidad_personas === 1 ? 'persona' : 'personas' }}</small>
                        </div>
                        <a href="{{ route('admin.reservas.show', $r) }}" class="folio-link">{{ $r->folio }}</a>
                    </li>
                @empty
                    <li class="vacio">No hay salidas confirmadas próximamente.</li>
                @endforelse
            </ul>
        </section>

        <section class="tarjeta-panel">
            <header>
                <h3>Accesos rápidos</h3>
                <small>Lo que más se usa en el día a día</small>
            </header>
            <div class="accesos">
                <a href="{{ route('admin.reservas.index') }}"><span>💳</span><b>Validar pagos</b><small>{{ $indicadores['por_validar'] }} pendientes</small></a>
                <a href="{{ route('admin.servicios.index') }}?nuevo=1"><span>➕</span><b>Nueva actividad</b><small>Agregar al catálogo</small></a>
                <a href="{{ route('admin.galeria.create') }}"><span>📷</span><b>Subir foto</b><small>A la galería</small></a>
                <a href="{{ route('admin.resenas.index', ['estado' => 'en_revision']) }}"><span>⭐</span><b>Moderar opiniones</b><small>Publicar o responder</small></a>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/panel.js') }}" defer></script>
@endpush
