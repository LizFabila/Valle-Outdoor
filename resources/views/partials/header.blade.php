<header class="sitio" id="cabecera">
    <div class="contenedor">
        <a href="{{ route('actividades') }}" class="logo" aria-label="Valle Outdoor, actividades">
            <img src="{{ asset('img/marca/logo-emblema.png') }}" alt="">
            <span class="marca"><b>VALLE</b><small>OUTDOOR</small></span>
        </a>
        <nav class="menu">
            <a href="{{ route('actividades') }}" @class(['principal', 'activo' => request()->routeIs('actividades', 'reservas.create')])>Actividades</a>
            <a href="{{ route('home') }}" @class(['ocultable', 'activo' => request()->routeIs('home')])>Inicio</a>
            <a href="{{ route('home') }}#opiniones" class="ocultable">Opiniones</a>
            <a href="{{ route('home') }}#galeria" class="ocultable">Galería</a>

            @guest
                <a href="{{ route('login') }}" @class(['btn btn-linea', 'activo' => request()->routeIs('login')])>Iniciar sesión</a>
                <a href="{{ route('registro') }}" class="btn btn-acc ocultable">Crear cuenta</a>
            @else
                @if (auth()->user()->esAdmin())
                    <a href="{{ route('admin.reservas.index') }}" @class(['btn btn-linea', 'activo' => request()->routeIs('admin.*')])>Panel</a>
                @else
                    <a href="{{ route('mis-reservas') }}" @class(['btn btn-linea', 'activo' => request()->routeIs('mis-reservas', 'reservas.show', 'reservas.pago')])>Mis reservas</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="salir-link" title="Cerrar sesión de {{ auth()->user()->nombre }}">Salir</button>
                </form>
            @endguest
        </nav>
    </div>
</header>
