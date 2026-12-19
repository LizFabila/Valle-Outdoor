@extends('layouts.app')

@section('titulo', 'Mi reserva')

@push('estilos')
    <link rel="stylesheet" href="{{ asset('css/reserva.css') }}">
@endpush

@section('contenido')
<section class="pagina">
    <div class="contenedor consulta">
        <div class="etiqueta-seccion">Mi reserva</div>
        <h2 class="titulo">Consulta tu <span class="lima">reserva</span></h2>
        <p style="color:var(--salvia);margin-top:1rem">Escribe el folio que recibiste al reservar y el correo con el que te registraste.</p>

        <div class="panel" style="margin-top:2rem">
            <form method="POST" action="{{ route('consulta.buscar') }}" style="margin-top:0">
                @csrf
                <input name="folio" placeholder="Folio, p. ej. VO-1042" value="{{ old('folio') }}" required>
                <input name="correo" type="email" placeholder="Correo" value="{{ old('correo') }}" required>
                <button class="btn btn-acc" type="submit">Consultar</button>
            </form>
            @if ($errors->any())
                <p class="aviso">{{ $errors->first() }}</p>
            @endif
        </div>
    </div>
</section>
@endsection
