<section class="bloque" id="servicios">
    <div class="contenedor">
        <div class="cabeza-seccion">
            <div>
                <div class="etiqueta-seccion">Actividades destacadas</div>
                <h2>Elige tu<br>próxima <span class="lima">aventura</span></h2>
            </div>
            <div>
                <a href="{{ route('actividades') }}" class="btn btn-linea">Ver todas las actividades <span class="flecha">→</span></a>
            </div>
        </div>

        <div class="grid-servicios grid-destacadas">
            @forelse ($actividades->take(3) as $actividad)
                @include('actividades._tarjeta')
            @empty
                <p class="vacio">Pronto publicaremos nuevas actividades.</p>
            @endforelse
        </div>
    </div>
</section>
