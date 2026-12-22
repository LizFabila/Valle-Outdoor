<footer class="sitio" id="pie">
    <div class="contenedor">
        <div>
            <a href="{{ route('actividades') }}" class="logo">
                <img src="{{ asset('img/marca/logo-emblema.png') }}" alt="">
                <span class="marca"><b>VALLE</b><small>OUTDOOR</small></span>
            </a>
            <p style="margin-top:1rem;max-width:280px">Turismo de aventura con guías certificados.</p>
        </div>
        <div>
            <h4>Explora</h4>
            <p><a href="{{ route('actividades') }}">Actividades</a><br><a href="{{ route('home') }}">Inicio</a><br><a href="{{ route('consulta.index') }}">Consultar reserva con folio</a><br><a href="{{ route('resenas.create') }}">Deja tu opinión</a></p>
        </div>
        <div>
            <h4>Contacto</h4>
            <p>contacto@valleoutdoor.com<br>722 559 2666</p>
        </div>
        <div>
            <h4>Síguenos</h4>
            <p><a href="https://www.instagram.com/valle.outdoor/" target="_blank" rel="noopener">@valle.outdoor</a></p>
        </div>
        <div class="legal"><span>© {{ date('Y') }} Valle Outdoor</span><a href="{{ route('creditos') }}">Créditos de fotos</a></div>
    </div>
</footer>
