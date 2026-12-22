@extends('layouts.admin')

@section('titulo', 'Galería')

@section('contenido')
    <div class="admin-cab">
        <div>
            <h2>Galería</h2>
            <p>Las fotos visibles aparecen en la galería del inicio, en el orden de esta lista.</p>
        </div>
        @can('create', \App\Models\FotoGaleria::class)
            <a href="{{ route('admin.galeria.create') }}" class="btn btn-acc">+ Agregar foto</a>
        @endcan
    </div>

    <div class="grid-admin-g">
        @forelse ($fotos as $foto)
            <div class="item-g">
                <div class="im" style="background-image:url('{{ $foto->url }}')">
                    @if ($foto->visible)
                        <span class="estado e-confirmada">Visible</span>
                    @else
                        <span class="estado e-rechazada">Oculta</span>
                    @endif
                </div>
                <div class="info"><b>{{ $foto->descripcion }}</b><small>{{ $foto->categoria_nombre }} · posición {{ $loop->iteration }}</small></div>
                <div class="acciones-tabla">
                    <form method="POST" action="{{ route('admin.galeria.mover', $foto) }}" class="inline">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="direccion" value="arriba">
                        <button class="btn btn-linea btn-chico" type="submit" @disabled($loop->first) aria-label="Subir">↑</button>
                    </form>
                    <a href="{{ route('admin.galeria.edit', $foto) }}" class="btn btn-linea btn-chico">Editar</a>
                    <form method="POST" action="{{ route('admin.galeria.destroy', $foto) }}" class="inline" data-confirmar="¿Borrar esta foto de la galería?">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-linea btn-chico" type="submit">Borrar</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="vacio">Todavía no hay fotos.</p>
        @endforelse
    </div>
@endsection
