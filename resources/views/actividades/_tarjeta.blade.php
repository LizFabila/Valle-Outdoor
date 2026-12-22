{{-- Tarjeta de una actividad. La usan el catálogo principal y la sección destacada de /inicio. --}}
<article class="tarjeta" data-categoria="{{ $servicio->categoria->value }}" data-url="{{ route('servicios.show', $servicio) }}">
    <div class="img" style="background-image:url('{{ $servicio->imagen_url }}')"></div>
    <div class="cuerpo">
        <h3>{{ $servicio->nombre }}</h3>
        <p>{{ $servicio->descripcion }}</p>
        <div class="pie">
            <div class="precio">{{ pesos($servicio->precio, false) }}<small>por persona</small></div>
            <a href="{{ route('servicios.show', $servicio) }}" class="btn btn-acc btn-chico">Ver detalles <span class="flecha">→</span></a>
        </div>
    </div>
</article>
