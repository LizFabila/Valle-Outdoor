<section class="bloque nosotros" id="nosotros">
    <div class="contenedor">
        <div class="collage">
            <div style="background-image:url('{{ asset('img/actividades/bosque.jpg') }}')"></div>
            <div style="background-image:url('{{ asset('img/actividades/arroyo.jpg') }}')"></div>
            <div style="background-image:url('{{ asset('img/actividades/escalada.jpg') }}')"></div>
        </div>
        <div>
            <div class="etiqueta-seccion">Calidad y servicio</div>
            <h2 class="titulo">Guías profesionales, <span class="lima">trato</span> personal</h2>
            <p>Nuestro equipo está certificado y recibe capacitación continua. Salimos en grupos pequeños para cuidar tu seguridad y el entorno del valle: senderos, ríos y paredes que queremos seguir disfrutando muchos años.</p>
            <div class="cifras">
                <div><b>{{ $actividades->count() }}</b><span>actividades guiadas</span></div>
                <div><b>{{ $actividades->max('cupo_maximo') ?? 0 }}</b><span>personas máximo por grupo</span></div>
                <div><b>100%</b><span>guías certificados</span></div>
            </div>
            <div class="mascota">
                <img src="{{ asset('img/actividades/perro.jpg') }}" alt="Perro bóxer, mascota del equipo">
                <div><strong>El guía de cuatro patas</strong><span>También es parte del equipo Valle Outdoor.</span></div>
            </div>
        </div>
    </div>
</section>
