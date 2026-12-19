<header class="sitio" id="cabecera">
    <div class="contenedor">
        <a href="{{ route('home') }}" class="logo" aria-label="Valle Outdoor, inicio">
            <img src="{{ asset('img/marca/logo-emblema.png') }}" alt="">
            <span class="marca"><b>VALLE</b><small>OUTDOOR</small></span>
        </a>
        <nav class="menu">
            <a href="{{ route('home') }}#servicios" class="ocultable">Actividades</a>
            <a href="{{ route('home') }}#opiniones" class="ocultable">Opiniones</a>
            <a href="{{ route('home') }}#galeria" class="ocultable">Galería</a>
            <a href="{{ route('consulta.index') }}" @class(['btn btn-linea', 'activo' => request()->routeIs('consulta.*', 'reservas.show')])>Mi reserva</a>
            <a href="{{ route('admin.reservas.index') }}" @class(['btn btn-linea', 'activo' => request()->routeIs('admin.*', 'login')])>Admin</a>
        </nav>
    </div>
</header>
