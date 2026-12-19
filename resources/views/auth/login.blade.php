@extends('layouts.app')

@section('titulo', 'Acceso de administración')

@section('contenido')
<section class="pagina">
    <div class="contenedor login">
        <div class="etiqueta-seccion">Administración</div>
        <h2 class="titulo">Panel <span class="lima">interno</span></h2>
        <div class="panel" style="margin-top:2rem">
            @env('local')
                <p class="ayuda">Usuario de prueba: <b style="color:var(--hueso)">admin@valleoutdoor.test</b> · <b style="color:var(--hueso)">valle2026</b></p>
            @endenv
            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="campo">
                    <label for="email">Correo</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus style="background:var(--dom)">
                </div>
                <div class="campo">
                    <label for="password">Contraseña</label>
                    <input id="password" name="password" type="password" required style="background:var(--dom)">
                </div>
                <label class="switch"><input type="checkbox" name="recordar" value="1"> Mantener sesión iniciada</label>
                @error('email') <span class="errores">{{ $message }}</span> @enderror
                <button class="btn btn-acc" type="submit">Entrar <span class="flecha">→</span></button>
            </form>
        </div>
    </div>
</section>
@endsection
