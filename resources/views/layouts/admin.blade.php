<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Panel') | Admin Valle Outdoor</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Cinzel:wght@700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @stack('estilos')
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body data-portada="0" class="es-admin">
    <div class="topbar-admin">
        <div class="contenedor">
            <span><b>Panel de administración</b> · {{ auth()->user()->nombre ?? '' }}</span>
            <div class="topbar-acciones">
                <a href="{{ route('actividades') }}" target="_blank" rel="noopener" class="btn btn-linea btn-chico">Ver vista de cliente ↗</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="btn btn-linea btn-chico">Cerrar sesión</button>
                </form>
            </div>
        </div>
    </div>

    <div class="admin">
        <aside>
            <small>Panel</small>
            <a href="{{ route('admin.panel') }}" @class(['activo' => request()->routeIs('admin.panel')])>Resumen</a>
            <a href="{{ route('admin.reservas.index') }}" @class(['activo' => request()->routeIs('admin.reservas.*')])>
                Pagos y reservas <span class="contador">{{ $pagosPorValidar }}</span>
            </a>
            <a href="{{ route('admin.calendario') }}" @class(['activo' => request()->routeIs('admin.calendario')])>Calendario</a>
            <a href="{{ route('admin.servicios.index') }}" @class(['activo' => request()->routeIs('admin.servicios.*')])>Servicios</a>
            <a href="{{ route('admin.zonas.index') }}" @class(['activo' => request()->routeIs('admin.zonas.*')])>Zonas</a>
            <a href="{{ route('admin.galeria.index') }}" @class(['activo' => request()->routeIs('admin.galeria.*')])>Galería</a>
            <a href="{{ route('admin.resenas.index') }}" @class(['activo' => request()->routeIs('admin.resenas.*')])>
                Opiniones @if ($resenasEnRevision ?? 0)<span class="contador">{{ $resenasEnRevision }}</span>@endif
            </a>
        </aside>
        <main>
            @yield('contenido')
        </main>
    </div>

    @include('partials.flash')

    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="{{ asset('js/admin.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
