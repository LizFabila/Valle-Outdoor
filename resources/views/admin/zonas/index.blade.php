@extends('layouts.admin')

@section('titulo', 'Zonas')

@php
    // Si el formulario regresó con errores, se vuelve a abrir la ventana con lo escrito.
    $reabrir = $errors->any() && old('_formulario') === 'zona'
        && str_starts_with((string) old('_accion'), route('admin.zonas.index'));
@endphp

@section('contenido')
    <div class="admin-cab">
        <div>
            <h2>Zonas</h2>
            <p>Lugares de Valle de Bravo donde se realizan las actividades. Se eligen al crear o editar un servicio.</p>
        </div>
        @can('create', \App\Models\Zona::class)
            <button type="button" class="btn btn-acc" data-zona-nueva>+ Nueva zona</button>
        @endcan
    </div>

    <div class="tabla">
        <table>
            <thead>
                <tr><th>Zona</th><th>Descripción</th><th>Actividades</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($zonas as $zona)
                    <tr>
                        <td><b>{{ $zona->nombre }}</b></td>
                        <td>{{ $zona->descripcion ?: '—' }}</td>
                        <td>
                            @if ($zona->actividades->isEmpty())
                                <span class="ayuda">Sin actividades</span>
                            @else
                                {{ $zona->actividades->pluck('nombre')->implode(', ') }}
                            @endif
                        </td>
                        <td>
                            <div class="acciones-tabla">
                                <button type="button" class="btn btn-linea btn-chico"
                                        data-zona-editar
                                        data-accion="{{ route('admin.zonas.update', $zona) }}"
                                        data-nombre="{{ $zona->nombre }}"
                                        data-descripcion="{{ $zona->descripcion }}">Editar</button>
                                @if ($zona->actividades->isEmpty())
                                    <form method="POST" action="{{ route('admin.zonas.destroy', $zona) }}" class="inline" data-confirmar="¿Borrar la zona «{{ $zona->nombre }}»?">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-linea btn-chico">Borrar</button>
                                    </form>
                                @else
                                    <button type="button" class="btn btn-linea btn-chico" disabled title="Tiene actividades asignadas">Borrar</button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="vacio">Todavía no hay zonas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <dialog class="modal-admin modal-chico" id="modal-zona" @if ($reabrir) data-abrir-al-cargar @endif>
        <div class="modal-admin-cab">
            <div>
                <h3 id="modal-zona-titulo">{{ old('_metodo') === 'PATCH' ? 'Editar zona' : 'Nueva zona' }}</h3>
                <p>El nombre aparece en la ficha pública de cada actividad.</p>
            </div>
            <button type="button" class="cerrar-modal" data-cerrar-modal aria-label="Cerrar">&times;</button>
        </div>
        <form method="POST" action="{{ $reabrir ? old('_accion') : route('admin.zonas.store') }}" class="modal-admin-cuerpo" id="form-zona" data-accion-nueva="{{ route('admin.zonas.store') }}">
            @csrf
            <input type="hidden" name="_formulario" value="zona">
            <input type="hidden" name="_accion" value="{{ $reabrir ? old('_accion') : route('admin.zonas.store') }}">
            <input type="hidden" name="_metodo" value="{{ $reabrir ? old('_metodo') : 'POST' }}">
            <input type="hidden" name="_method" value="{{ $reabrir ? old('_metodo') : 'POST' }}">
            <div class="campo">
                <label for="zona-nombre">Nombre</label>
                <input id="zona-nombre" name="nombre" maxlength="80" placeholder="Ej. Mirador La Peña" value="{{ $reabrir ? old('nombre') : '' }}" required>
                @error('nombre') <span class="errores">{{ $message }}</span> @enderror
            </div>
            <div class="campo" style="margin-top:1rem">
                <label for="zona-descripcion">Descripción o referencia (opcional)</label>
                <textarea id="zona-descripcion" name="descripcion" rows="3" maxlength="255" placeholder="Cómo llegar o punto de encuentro">{{ $reabrir ? old('descripcion') : '' }}</textarea>
                @error('descripcion') <span class="errores">{{ $message }}</span> @enderror
            </div>
            <div class="acciones-modal">
                <button type="button" class="btn btn-linea" data-cerrar-modal>Cancelar</button>
                <button type="submit" class="btn btn-acc">Guardar zona</button>
            </div>
        </form>
    </dialog>
@endsection
