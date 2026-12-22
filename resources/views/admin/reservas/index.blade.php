@extends('layouts.admin')

@section('titulo', 'Pagos y reservas')

@php
    $filtros = [
        'pendiente_validacion' => 'Por validar',
        'pendiente_pago' => 'Sin comprobante',
        'confirmada' => 'Confirmadas',
        'rechazada' => 'Rechazadas',
        'todas' => 'Todas',
    ];
@endphp

@section('contenido')
    <div class="admin-cab">
        <div>
            <h2>Pagos y reservas</h2>
            <p>Revisa los comprobantes y confirma o rechaza cada reserva.</p>
        </div>
    </div>

    <div class="kpis">
        <div class="kpi destacado"><span>Por validar</span><b>{{ $indicadores['por_validar'] }}</b></div>
        <div class="kpi"><span>Sin comprobante</span><b>{{ $indicadores['sin_comprobante'] }}</b></div>
        <div class="kpi"><span>Confirmadas</span><b>{{ $indicadores['confirmadas'] }}</b></div>
        <div class="kpi"><span>Ingresos confirmados</span><b>{{ pesos($indicadores['ingresos'], false) }}</b></div>
    </div>

    <nav class="filtros">
        @foreach ($filtros as $valor => $texto)
            <a href="{{ route('admin.reservas.index', ['estado' => $valor]) }}" @class(['activo' => $filtro === $valor])>{{ $texto }}</a>
        @endforeach
    </nav>

    <div class="tabla">
        <table>
            <thead>
                <tr><th>Folio</th><th>Cliente</th><th>Actividad</th><th>Fecha</th><th>Total</th><th>Estado</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($reservas as $reserva)
                    <tr>
                        <td><b>{{ $reserva->folio }}</b></td>
                        <td>{{ $reserva->cliente->nombre_completo }}<small>{{ $reserva->cliente->email }}</small></td>
                        <td>
                            <div class="con-mini">
                                <div class="miniatura" style="background-image:url('{{ $reserva->actividad->imagen_url }}')"></div>
                                <div>{{ $reserva->actividad->nombre }}<small>{{ $reserva->cantidad_personas }} persona(s)</small></div>
                            </div>
                        </td>
                        <td>{{ $reserva->fecha->translatedFormat('D j \d\e M') }}<small>{{ $reserva->hora }}</small></td>
                        <td>{{ pesos($reserva->total) }}</td>
                        <td><x-estado-reserva :estado="$reserva->estado" /></td>
                        <td>
                            @if ($reserva->ultimoPago)
                                @can('validar', $reserva)
                                    <a href="{{ route('admin.reservas.show', $reserva) }}" class="btn btn-acc btn-chico">Revisar pago</a>
                                @else
                                    <a href="{{ route('admin.reservas.show', $reserva) }}" class="btn btn-linea btn-chico">Ver</a>
                                @endcan
                            @else
                                <span class="ayuda">Esperando pago</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="vacio">No hay reservas en este estado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($reservas->hasPages())
        <div class="paginacion">
            @foreach ($reservas->getUrlRange(1, $reservas->lastPage()) as $pagina => $url)
                <a href="{{ $url }}" @class(['actual' => $pagina === $reservas->currentPage()])>{{ $pagina }}</a>
            @endforeach
        </div>
    @endif
@endsection
