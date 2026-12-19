@extends('layouts.admin')

@section('titulo', 'Nuevo servicio')

@section('contenido')
    <a href="{{ route('admin.servicios.index') }}" class="volver-link">← Servicios</a>
    <div class="admin-cab"><div><h2>Nuevo servicio</h2><p>Se publicará en el catálogo si lo marcas como visible.</p></div></div>

    <form method="POST" action="{{ route('admin.servicios.store') }}" enctype="multipart/form-data" class="panel-form">
        @include('admin.servicios._form')
    </form>
@endsection
