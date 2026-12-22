<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'La aventura es hoy') | Valle Outdoor</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Cinzel:wght@700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    @stack('estilos')
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body data-portada="@yield('portada', '0')">
    @auth
        @if (auth()->user()->esAdmin() && ! request()->routeIs('admin.*'))
            <div class="barra-admin">
                <span><b>Estás con la cuenta de administrador.</b> Las reservas y "Mis reservas" son solo para clientes.</span>
                <a href="{{ route('admin.reservas.index') }}">Volver al panel ↗</a>
            </div>
        @endif
    @endauth
    @include('partials.header')

    <main>
        @yield('contenido')
    </main>

    @include('partials.footer')
    @include('partials.flash')

    <script src="{{ asset('js/app.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
