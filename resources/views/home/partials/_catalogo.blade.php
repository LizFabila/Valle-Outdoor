<section class="bloque" id="servicios">
    <div class="contenedor">
        <div class="cabeza-seccion">
            <div>
                <div class="etiqueta-seccion">Actividades</div>
                <h2>Elige tu<br>próxima <span class="lima">aventura</span></h2>
            </div>
            <p>Precios por persona en pesos mexicanos. Todas incluyen guía certificado, equipo de seguridad y seguro de accidentes.</p>
        </div>

        <div class="grid-servicios">
            @forelse ($servicios as $servicio)
                <article class="tarjeta">
                    <div class="img" style="background-image:url('{{ $servicio->imagen_url }}')"></div>
                    <span class="num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="dur">{{ $servicio->duracion }}</span>
                    <div class="cuerpo">
                        <h3>{{ $servicio->nombre }}</h3>
                        <p>{{ $servicio->descripcion }}</p>
                        <div class="pie">
                            <div class="precio">{{ pesos($servicio->precio, false) }}<small>por persona · hasta {{ $servicio->cupo }} por salida</small></div>
                            <a href="{{ route('reservas.create', $servicio) }}" class="btn btn-acc btn-chico">Reservar <span class="flecha">→</span></a>
                        </div>
                    </div>
                </article>
            @empty
                <p class="vacio">Pronto publicaremos nuevas actividades.</p>
            @endforelse
        </div>
    </div>
</section>
