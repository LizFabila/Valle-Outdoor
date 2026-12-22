{{-- Tarjeta de una actividad. La usan el catálogo principal y la sección destacada de /inicio. --}}
<article class="tarjeta" data-categoria="{{ $actividad->categoria?->slug }}" data-url="{{ route('servicios.show', $actividad) }}">
    <div class="img" style="background-image:url('{{ $actividad->imagen_url }}')"></div>
    <div class="cuerpo">
        <h3>{{ $actividad->nombre }}</h3>
        <p>{{ $actividad->descripcion }}</p>
        <div class="pie">
            <div class="precio">{{ pesos($actividad->precio, false) }}<small>por persona</small></div>
            <a href="{{ route('servicios.show', $actividad) }}" class="btn btn-acc btn-chico">Ver detalles <span class="flecha">→</span></a>
        </div>
    </div>
</article>
