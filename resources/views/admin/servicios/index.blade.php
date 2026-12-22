@extends('layouts.admin')

@section('titulo', 'Servicios')

@section('contenido')
    <div class="admin-cab">
        <div>
            <h2>Servicios</h2>
            <p>Lo que publiques aquí aparece en el catálogo del sitio.</p>
        </div>
        @can('create', \App\Models\Actividad::class)
            <button type="button" class="btn btn-acc" data-abrir-modal="modal-servicio">+ Nuevo servicio</button>
        @endcan
    </div>

    <div class="tabla">
        <table>
            <thead>
                <tr><th>Servicio</th><th>Duración</th><th>Precio</th><th>Cupo</th><th>Horarios</th><th>Visible</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($actividades as $actividad)
                    <tr>
                        <td>
                            <div class="con-mini">
                                <div class="miniatura" style="background-image:url('{{ $actividad->imagen_url }}')"></div>
                                <div><a href="{{ route('admin.servicios.show', $actividad) }}" style="color:var(--tinta)"><b>{{ $actividad->nombre }}</b></a><small>{{ \Illuminate\Support\Str::limit($actividad->descripcion, 46) }}</small></div>
                            </div>
                        </td>
                        <td>{{ $actividad->duracion }}</td>
                        <td>{{ pesos($actividad->precio) }}</td>
                        <td>{{ $actividad->cupo_maximo }}</td>
                        <td>{{ $actividad->dias_texto }}<small>{{ implode(', ', $actividad->horas) }}</small></td>
                        <td>
                            @if ($actividad->activa)
                                <span class="estado e-confirmada">Sí</span>
                            @else
                                <span class="estado e-pendiente_pago">Oculto</span>
                            @endif
                        </td>
                        <td>
                            <div class="acciones-tabla">
                                <a href="{{ route('admin.servicios.edit', $actividad) }}" class="btn btn-linea btn-chico">Editar</a>
                                <form method="POST" action="{{ route('admin.servicios.destroy', $actividad) }}" class="inline" data-confirmar="¿Borrar «{{ $actividad->nombre }}»? Esta acción no se puede deshacer.">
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

    {{-- Alta de servicio sin salir de la lista. Si hay errores, se vuelve a abrir sola. --}}
    @can('create', \App\Models\Actividad::class)
        <dialog class="modal-admin" id="modal-servicio" @if ($errors->any() && old('_formulario') === 'nuevo-servicio') data-abrir-al-cargar @endif>
            <div class="modal-admin-cab">
                <div>
                    <h3>Nuevo servicio</h3>
                    <p>Se publicará en el catálogo si lo marcas como visible.</p>
                </div>
                <button type="button" class="cerrar-modal" data-cerrar-modal aria-label="Cerrar">&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.servicios.store') }}" enctype="multipart/form-data" class="modal-admin-cuerpo">
                <input type="hidden" name="_formulario" value="nuevo-servicio">
                @include('admin.servicios._form', ['actividad' => $nueva, 'enModal' => true])
            </form>
        </dialog>
    @endcan
@endsection
