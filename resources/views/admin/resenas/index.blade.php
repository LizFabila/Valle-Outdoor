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
        use App\Enums\EstadoResena;
        $estados = [
            null => ['Todas', 'linea'],
            EstadoResena::EnRevision->value => ['En revisión', 'linea'],
            EstadoResena::Publicada->value => ['Publicadas', 'acc'],
            EstadoResena::Oculta->value => ['Ocultas', 'linea'],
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
            <label for="f-servicio">Experiencia</label>
            <select name="servicio" id="f-servicio">
                <option value="">Todas</option>
                @foreach ($servicios as $s)
                    <option value="{{ $s->id }}" @selected(($filtros['servicio'] ?? null) == $s->id)>{{ $s->nombre }}</option>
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
        @forelse ($resenas as $resena)
            @php $estado = $resena->estado; @endphp
            <article class="resena-admin">
                <header>
                    <x-estrellas :valor="$resena->estrellas" />
                    <span class="badge-estado e-{{ $estado->value }}">{{ $estado->etiqueta() }}</span>
                </header>
                <h3>{{ $resena->servicio?->nombre ?? 'Sin actividad' }}</h3>
                <p class="meta">{{ $resena->nombre }} · {{ $resena->created_at->translatedFormat('j M Y') }}</p>

                @if ($resena->foto)
                    <img src="{{ $resena->urlFoto() }}" alt="Foto adjunta por {{ $resena->nombre }}" class="foto-resena">
                @endif

                <p class="comentario">{{ $resena->comentario }}</p>

                @if ($resena->respuesta)
                    <div class="respuesta">
                        <b>Respuesta del equipo</b>
                        <p>{{ $resena->respuesta }}</p>
                        <small>{{ $resena->respondida_en?->diffForHumans() }}</small>
                    </div>
                @endif

                <div class="acciones-resena">
                    @if ($estado !== EstadoResena::Publicada)
                        <form method="POST" action="{{ route('admin.resenas.estado', $resena) }}" class="inline">
                            @csrf @method('PATCH')
                            <input type="hidden" name="estado" value="{{ EstadoResena::Publicada->value }}">
                            <button type="submit" class="btn btn-acc btn-chico">Publicar</button>
                        </form>
                    @endif
                    @if ($estado !== EstadoResena::Oculta)
                        <form method="POST" action="{{ route('admin.resenas.estado', $resena) }}" class="inline">
                            @csrf @method('PATCH')
                            <input type="hidden" name="estado" value="{{ EstadoResena::Oculta->value }}">
                            <button type="submit" class="btn btn-linea btn-chico">Ocultar</button>
                        </form>
                    @endif
                    @if ($estado !== EstadoResena::EnRevision)
                        <form method="POST" action="{{ route('admin.resenas.estado', $resena) }}" class="inline">
                            @csrf @method('PATCH')
                            <input type="hidden" name="estado" value="{{ EstadoResena::EnRevision->value }}">
                            <button type="submit" class="btn btn-linea btn-chico">Regresar a revisión</button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('admin.resenas.destroy', $resena) }}" class="inline" data-confirmar="¿Eliminar esta reseña? No se puede deshacer.">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-linea btn-chico borrar">Eliminar</button>
                    </form>
                    <button type="button" class="btn btn-linea btn-chico" data-responder="#r-{{ $resena->id }}">Responder</button>
                </div>

                <form method="POST" action="{{ route('admin.resenas.responder', $resena) }}" class="form-responder" id="r-{{ $resena->id }}" hidden>
                    @csrf @method('PATCH')
                    <label for="resp-{{ $resena->id }}">Respuesta pública</label>
                    <textarea name="respuesta" id="resp-{{ $resena->id }}" rows="3" maxlength="800" required placeholder="Gracias por tu visita...">{{ $resena->respuesta }}</textarea>
                    <button class="btn btn-acc btn-chico" type="submit">Publicar respuesta</button>
                </form>
            </article>
        @empty
            <p class="vacio">No hay reseñas que coincidan con los filtros.</p>
        @endforelse
    </div>

    <div class="paginacion">{{ $resenas->links() }}</div>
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
