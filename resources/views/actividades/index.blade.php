@extends('layouts.app')

@section('titulo', 'Actividades')

@push('estilos')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endpush

@section('contenido')
    {{-- Encabezado corto: las actividades se ven sin tener que desplazarse --}}
    <section class="intro-actividades">
        <div class="contenedor">
            <div>
                <h1>Elige tu próxima <span class="lima">aventura</span></h1>
            </div>
        </div>
    </section>

    <section class="catalogo" id="servicios">
        <div class="contenedor">
            @guest
                <div class="aviso-invitado">
                    <span><b>Estás navegando como invitado.</b> Puedes ver todas las actividades; para reservar te pediremos iniciar sesión o crear una cuenta.</span>
                    <span class="acciones-aviso">
                        <a href="{{ route('login') }}" class="btn btn-linea btn-chico">Iniciar sesión</a>
                        <a href="{{ route('registro') }}" class="btn btn-acc btn-chico">Crear cuenta</a>
                    </span>
                </div>
            @endguest


            <div class="grid-servicios">
                @forelse ($servicios as $servicio)
                    @include('actividades._tarjeta')
                @empty
                    <p class="vacio">Pronto publicaremos nuevas actividades.</p>
                @endforelse
            </div>

            <a href="{{ route('home') }}" class="mas-inicio">
                <span>¿Quieres conocernos primero?</span>
                <b>Ir al inicio: opiniones, galería y cómo reservar <span class="flecha">→</span></b>
            </a>
        </div>
    </section>
@endsection

