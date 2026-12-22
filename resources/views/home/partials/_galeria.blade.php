<section class="bloque" id="galeria">
    <div class="contenedor">
        <div class="cabeza-seccion">
            <div>
                <div class="etiqueta-seccion">Galería</div>
                <h2>Así se vive<br>el <span class="lima">valle</span></h2>
            </div>
            <div class="filtros-g" id="filtros-g">
                <button type="button" class="activo" data-categoria="Todas">Todas</button>
                @foreach ($categoriasGaleria as $categoria)
                    <button type="button" data-categoria="{{ $categoria }}">{{ $categoria }}</button>
                @endforeach
            </div>
        </div>

        <div class="galeria" id="galeria-grid">
            @forelse ($fotos as $foto)
                <figure class="foto-g" data-categoria="{{ $foto->categoria_nombre }}" data-descripcion="{{ $foto->descripcion }}">
                    <img src="{{ $foto->url }}" alt="{{ $foto->descripcion }}" loading="lazy">
                    <figcaption><small>{{ $foto->categoria_nombre }}</small>{{ $foto->descripcion }}</figcaption>
                </figure>
            @empty
                <p class="vacio">Aún no hay fotos.</p>
            @endforelse
        </div>
    </div>
</section>

<div class="visor oculto" id="visor">
    <button class="cerrar cerrar-v" id="v-cerrar" aria-label="Cerrar">&times;</button>
    <button class="nav-v ant" id="v-ant" aria-label="Anterior">←</button>
    <img id="v-img" alt="">
    <p id="v-txt"></p>
    <button class="nav-v sig" id="v-sig" aria-label="Siguiente">→</button>
</div>
