@extends('layouts.admin')

@section('titulo', 'Opiniones')

@section('contenido')
    <div class="admin-cab">
        <div>
            <h2>Opiniones de clientes</h2>
            <p>Calificaciones de las experiencias vividas. Publica, oculta o responde cada opinión.</p>
        </div>
    </div>

    @php
        $estados = [
            null => ['Todas', 'linea'],
            'en_revision' => ['En revisión', 'linea'],
            'publicada' => ['Publicadas', 'acc'],
            'oculta' => ['Ocultas', 'linea'],
        ];
    @endphp

    <div class="filtros-resenas">
        @foreach ($estados as $valor => [$texto, $_])
            @php
                $esActual = ($filtros['estado'] ?? null) === $valor;
                $url = request()->fullUrlWithQuery(['estado' => $valor]);
            @endphp
            <a href="{{ $url }}" @class(['filtro-estado', 'activo' => $esActual])>
                {{ $texto }}
                <b>{{ $valor ? ($conteos[$valor] ?? 0) : $conteos->sum() }}</b>
            </a>
        @endforeach
    </div>

    <form method="GET" class="filtros-form" action="{{ route('admin.resenas.index') }}">
        <input type="hidden" name="estado" value="{{ $filtros['estado'] ?? '' }}">
        <div class="campo">
            <label for="f-actividad">Experiencia</label>
            <select name="actividad" id="f-actividad">
                <option value="">Todas</option>
                @foreach ($actividades as $s)
                    <option value="{{ $s->id }}" @selected(($filtros['actividad'] ?? null) == $s->id)>{{ $s->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div class="campo">
            <label for="f-estrellas">Estrellas</label>
            <select name="estrellas" id="f-estrellas">
                <option value="">Todas</option>
                @for ($n = 5; $n >= 1; $n--)
                    <option value="{{ $n }}" @selected(($filtros['estrellas'] ?? null) == $n)>{{ $n }} {{ $n === 1 ? 'estrella' : 'estrellas' }}</option>
                @endfor
            </select>
        </div>
        <button class="btn btn-acc" type="submit">Filtrar</button>
    </form>

    <div class="lista-resenas-admin">
        @forelse ($opiniones as $opinion)
            @php $estado = $opinion->estado->clave; @endphp
            <article class="resena-admin">
                <header>
                    <x-estrellas :valor="$opinion->calificacion" />
                    <span class="badge-estado e-{{ $estado }}">{{ $opinion->estado->nombre }}</span>
                </header>
                <h3>{{ $opinion->actividad?->nombre ?? 'Sin actividad' }}</h3>
                <p class="meta">{{ $opinion->nombre }} · {{ $opinion->created_at->translatedFormat('j M Y') }}</p>

                @if ($opinion->foto)
                    <img src="{{ $opinion->urlFoto() }}" alt="Foto adjunta por {{ $opinion->nombre }}" class="foto-resena">
                @endif

                <p class="comentario">{{ $opinion->comentario }}</p>

                @if ($opinion->respuesta)
                    <div class="respuesta">
                        <b>Respuesta del equipo</b>
                        <p>{{ $opinion->respuesta }}</p>
                        <small>{{ $opinion->respondida_en?->diffForHumans() }}</small>
                    </div>
                @endif

                <div class="acciones-resena">
                    @if ($estado !== 'publicada')
                        <form method="POST" action="{{ route('admin.resenas.estado', $opinion) }}" class="inline">
                            @csrf @method('PATCH')
                            <input type="hidden" name="estado" value="publicada">
                            <button type="submit" class="btn btn-acc btn-chico">Publicar</button>
                        </form>
                    @endif
                    @if ($estado !== 'oculta')
                        <form method="POST" action="{{ route('admin.resenas.estado', $opinion) }}" class="inline">
                            @csrf @method('PATCH')
                            <input type="hidden" name="estado" value="oculta">
                            <button type="submit" class="btn btn-linea btn-chico">Ocultar</button>
                        </form>
                    @endif
                    @if ($estado !== 'en_revision')
                        <form method="POST" action="{{ route('admin.resenas.estado', $opinion) }}" class="inline">
                            @csrf @method('PATCH')
                            <input type="hidden" name="estado" value="en_revision">
                            <button type="submit" class="btn btn-linea btn-chico">Regresar a revisión</button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('admin.resenas.destroy', $opinion) }}" class="inline" data-confirmar="¿Eliminar esta reseña? No se puede deshacer.">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-linea btn-chico borrar">Eliminar</button>
                    </form>
                    <button type="button" class="btn btn-linea btn-chico" data-responder="#r-{{ $opinion->id }}">Responder</button>
                </div>

                <form method="POST" action="{{ route('admin.resenas.responder', $opinion) }}" class="form-responder" id="r-{{ $opinion->id }}" hidden>
                    @csrf @method('PATCH')
                    <label for="resp-{{ $opinion->id }}">Respuesta pública</label>
                    <textarea name="respuesta" id="resp-{{ $opinion->id }}" rows="3" maxlength="800" required placeholder="Gracias por tu visita...">{{ $opinion->respuesta }}</textarea>
                    <button class="btn btn-acc btn-chico" type="submit">Publicar respuesta</button>
                </form>
            </article>
        @empty
            <p class="vacio">No hay reseñas que coincidan con los filtros.</p>
        @endforelse
    </div>

    <div class="paginacion">{{ $opiniones->links() }}</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('[data-responder]').forEach(b => b.addEventListener('click', () => {
    const f = document.querySelector(b.dataset.responder);
    f.hidden = !f.hidden;
    if (!f.hidden) f.querySelector('textarea').focus();
}));
</script>
@endpush
