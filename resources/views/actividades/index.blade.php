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

            <div class="grid-servicios">
                @forelse ($actividades as $actividad)
                    @include('actividades._tarjeta')
                @empty
                    <p class="vacio">Pronto publicaremos nuevas actividades.</p>
                @endforelse
            </div>

        </div>
    </section>
@endsection

