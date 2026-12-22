@extends('layouts.admin')

@section('titulo', $actividad->nombre)

@section('contenido')
    <a href="{{ route('admin.servicios.index') }}" class="volver-link">← Servicios</a>
    <div class="admin-cab">
        <div><h2>{{ $actividad->nombre }}</h2><p>{{ $actividad->reservas_count }} {{ Str::plural('reserva', $actividad->reservas_count) }} en total.</p></div>
        <a href="{{ route('admin.servicios.edit', $actividad) }}" class="btn btn-acc">Editar servicio</a>
    </div>

    <div class="ficha">
        <div class="foto" style="background-image:url('{{ $actividad->imagen_url }}')"></div>
        <div>
            <div class="resumen" style="margin-top:0">
                <div class="fila"><span>Categoría</span><span>{{ $actividad->categoria->nombre }}</span></div>
                <div class="fila"><span>Zona</span><span>{{ $actividad->zona->nombre }}</span></div>
                <div class="fila"><span>Duración</span><span>{{ $actividad->duracion }}</span></div>
                <div class="fila"><span>Cupo por horario</span><span>{{ $actividad->cupo_maximo }}</span></div>
                <div class="fila"><span>Horarios</span><span>{{ $actividad->dias_texto }} · {{ implode(', ', $actividad->horas) }}</span></div>
                <div class="fila"><span>Visible</span><span>{{ $actividad->activa ? 'Sí' : 'No' }}</span></div>
                <div class="fila total"><span>Precio por persona</span><span>{{ pesos($actividad->precio) }}</span></div>
            </div>
            <p style="color:var(--gris)">{{ $actividad->descripcion }}</p>
            <p class="aviso"><b>Requisitos:</b> {{ $actividad->requisitos_texto ?: 'Ninguno' }}</p>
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
                        <td>{{ $reserva->cliente->nombre_completo }}</td>
                        <td>{{ $reserva->fecha->translatedFormat('D j \d\e M') }} · {{ $reserva->hora }}</td>
                        <td>{{ $reserva->cantidad_personas }}</td>
                        <td><x-estado-reserva :estado="$reserva->estado" /></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="vacio">Sin reservas próximas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
