{{-- Tarjeta de una actividad. La usan el catálogo principal y la sección destacada de /inicio. --}}
<article class="tarjeta" data-categoria="{{ $servicio->categoria->value }}">
    <div class="img" style="background-image:url('{{ $servicio->imagen_url }}')"></div>
    <span class="cat">{{ $servicio->categoria->etiqueta() }}</span>
    <div class="cuerpo">
        <h3>{{ $servicio->nombre }}</h3>
        <p>{{ $servicio->descripcion }}</p>
        <div class="pie">
            <div class="precio">{{ pesos($servicio->precio, false) }}<small>por persona</small></div>
            <a href="{{ route('reservas.create', $servicio) }}" class="btn btn-acc btn-chico"
               @guest title="Inicia sesión o crea tu cuenta para reservar" @endguest>
                Reservar <span class="flecha">→</span>
            </a>
        </div>
    </div>
</article>
