@extends('layouts.app')

@section('titulo', 'La aventura es hoy')
@section('portada', '1')

@push('estilos')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endpush

@section('contenido')
    @include('home.partials._hero')
    @include('home.partials._cinta')
    @include('home.partials._catalogo')
    @include('home.partials._resenas')
    @include('home.partials._como-reservar')
    @include('home.partials._galeria')
    @include('home.partials._nosotros')
    @include('home.partials._cierre')
@endsection

@push('scripts')
    <script src="{{ asset('js/home.js') }}" defer></script>
@endpush
