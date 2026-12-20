@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('contenido')
<section class="pagina pagina-cuenta">
    <div class="contenedor login">
        <div class="etiqueta-seccion">Tu cuenta</div>
        <h2 class="titulo">Inicia <span class="lima">sesión</span></h2>

        @if (session('aviso_login'))
            <p class="aviso">{{ session('aviso_login') }}</p>
        @endif

        <div class="panel" style="margin-top:1.6rem">
            <div class="pestanas">
                <span class="activa">Iniciar sesión</span>
                <a href="{{ route('registro') }}">Crear cuenta</a>
            </div>
            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="campo">
                    <label for="email">Correo</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
                </div>
                <div class="campo">
                    <label for="password">Contraseña</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required>
                </div>
                <label class="switch"><input type="checkbox" name="recordar" value="1"> Mantener sesión iniciada</label>
                @error('email') <span class="errores">{{ $message }}</span> @enderror
                <button class="btn btn-acc" type="submit">Entrar <span class="flecha">→</span></button>
            </form>
            @env('local')
                <p class="ayuda" style="margin-top:1.2rem">Cuentas de prueba (contraseña <b>valle2026</b>): cliente <b>ana@correo.com</b> · admin <b>admin@valleoutdoor.test</b></p>
            @endenv
        </div>
        <p class="nota-cuenta">¿Solo quieres mirar? <a href="{{ route('actividades') }}">Sigue explorando como invitado</a>.</p>
    </div>
</section>
@endsection
