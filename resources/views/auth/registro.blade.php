@extends('layouts.app')

@section('titulo', 'Crear cuenta')

@section('contenido')
<section class="pagina pagina-cuenta">
    <div class="contenedor login">
        <div class="etiqueta-seccion">Tu cuenta</div>
        <h2 class="titulo">Crea tu <span class="lima">cuenta</span></h2>

        @if (session('aviso_login'))
            <p class="aviso">{{ session('aviso_login') }}</p>
        @endif

        <div class="panel" style="margin-top:1.6rem">
            <div class="pestanas">
                <a href="{{ route('login') }}">Iniciar sesión</a>
                <span class="activa">Crear cuenta</span>
            </div>
            <form method="POST" action="{{ route('registro.store') }}">
                @csrf
                <div class="campo">
                    <label for="name">Nombre completo</label>
                    <input id="name" name="name" value="{{ old('name') }}" autocomplete="name" required autofocus>
                    @error('name') <span class="errores">{{ $message }}</span> @enderror
                </div>
                <div class="campo">
                    <label for="email">Correo</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
                    <span class="ayuda">Aquí recibirás tus folios y confirmaciones.</span>
                    @error('email') <span class="errores">{{ $message }}</span> @enderror
                </div>
                <div class="campo">
                    <label for="telefono">Teléfono</label>
                    <input id="telefono" name="telefono" value="{{ old('telefono') }}" placeholder="10 dígitos" autocomplete="tel" required>
                    @error('telefono') <span class="errores">{{ $message }}</span> @enderror
                </div>
                <div class="form-grid">
                    <div class="campo">
                        <label for="password">Contraseña</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required>
                    </div>
                    <div class="campo">
                        <label for="password_confirmation">Repite la contraseña</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                    </div>
                </div>
                <span class="ayuda">Mínimo 8 caracteres.</span>
                @error('password') <span class="errores">{{ $message }}</span> @enderror
                <button class="btn btn-acc" type="submit">Crear cuenta y continuar <span class="flecha">→</span></button>
            </form>
        </div>
        <p class="nota-cuenta">¿Solo quieres mirar? <a href="{{ route('actividades') }}">Sigue explorando como invitado</a>.</p>
    </div>
</section>
@endsection
