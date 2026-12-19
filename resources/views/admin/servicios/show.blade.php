@extends('layouts.admin')

@section('titulo', $servicio->nombre)

@section('contenido')
    <a href="{{ route('admin.servicios.index') }}" class="volver-link">← Servicios</a>
    <div class="admin-cab">
        <div><h2>{{ $servicio->nombre }}</h2><p>{{ $servicio->reservas_count }} {{ Str::plural('reserva', $servicio->reservas_count) }} en total.</p></div>
        <a href="{{ route('admin.servicios.edit', $servicio) }}" class="btn btn-acc">Editar servicio</a>
    </div>

    <div class="ficha">
        <div class="foto" style="background-image:url('{{ $servicio->imagen_url }}')"></div>
        <div>
            <div class="resumen" style="margin-top:0">
                <div class="fila"><span>Categoría</span><span>{{ $servicio->categoria->etiqueta() }}</span></div>
                <div class="fila"><span>Duración</span><span>{{ $servicio->duracion }}</span></div>
                <div class="fila"><span>Cupo por horario</span><span>{{ $servicio->cupo }}</span></div>
                <div class="fila"><span>Horarios</span><span>{{ implode(', ', $servicio->horarios) }}</span></div>
                <div class="fila"><span>Visible</span><span>{{ $servicio->activo ? 'Sí' : 'No' }}</span></div>
                <div class="fila total"><span>Precio por persona</span><span>{{ pesos($servicio->precio) }}</span></div>
            </div>
            <p style="color:var(--salvia)">{{ $servicio->descripcion }}</p>
            <p class="aviso"><b>Requisitos:</b> {{ $servicio->requisitos ?: 'Ninguno' }}</p>
        </div>
    </div>

    <h3 style="font-size:1.4rem;margin:2.4rem 0 1rem">Próximas reservas</h3>
    <div class="tabla">
        <table>
            <thead><tr><th>Folio</th><th>Cliente</th><th>Fecha</th><th>Personas</th><th>Estado</th></tr></thead>
            <tbody>
                @forelse ($proximas as $reserva)
                    <tr>
                        <td><b>{{ $reserva->folio }}</b></td>
                        <td>{{ $reserva->nombre }}</td>
                        <td>{{ $reserva->fecha->translatedFormat('D j \d\e M') }} · {{ $reserva->horario }}</td>
                        <td>{{ $reserva->personas }}</td>
                        <td><x-estado-reserva :estado="$reserva->estado" /></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="vacio">Sin reservas próximas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
