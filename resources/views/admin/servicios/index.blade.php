@extends('layouts.admin')

@section('titulo', 'Servicios')

@section('contenido')
    <div class="admin-cab">
        <div>
            <h2>Servicios</h2>
            <p>Lo que publiques aquí aparece en el catálogo del sitio.</p>
        </div>
        @can('create', \App\Models\Servicio::class)
            <a href="{{ route('admin.servicios.create') }}" class="btn btn-acc">+ Nuevo servicio</a>
        @endcan
    </div>

    <div class="tabla">
        <table>
            <thead>
                <tr><th>Servicio</th><th>Duración</th><th>Precio</th><th>Cupo</th><th>Horarios</th><th>Visible</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($servicios as $servicio)
                    <tr>
                        <td>
                            <div class="con-mini">
                                <div class="miniatura" style="background-image:url('{{ $servicio->imagen_url }}')"></div>
                                <div><a href="{{ route('admin.servicios.show', $servicio) }}" style="color:var(--hueso)"><b>{{ $servicio->nombre }}</b></a><small>{{ \Illuminate\Support\Str::limit($servicio->descripcion, 46) }}</small></div>
                            </div>
                        </td>
                        <td>{{ $servicio->duracion }}</td>
                        <td>{{ pesos($servicio->precio) }}</td>
                        <td>{{ $servicio->cupo }}</td>
                        <td>{{ implode(', ', $servicio->horarios) }}</td>
                        <td>
                            @if ($servicio->activo)
                                <span class="estado e-confirmada">Sí</span>
                            @else
                                <span class="estado e-pendiente_pago">Oculto</span>
                            @endif
                        </td>
                        <td>
                            <div class="acciones-tabla">
                                <a href="{{ route('admin.servicios.edit', $servicio) }}" class="btn btn-linea btn-chico">Editar</a>
                                <form method="POST" action="{{ route('admin.servicios.destroy', $servicio) }}" class="inline" data-confirmar="¿Borrar «{{ $servicio->nombre }}»? Esta acción no se puede deshacer.">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-linea btn-chico" type="submit">Borrar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="vacio">Todavía no hay servicios.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
