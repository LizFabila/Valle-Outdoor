@extends('layouts.admin')

@section('titulo', 'Editar '.$actividad->nombre)

@section('contenido')
    <a href="{{ route('admin.servicios.index') }}" class="volver-link">← Servicios</a>
    <div class="admin-cab"><div><h2>Editar · {{ $actividad->nombre }}</h2><p>Los cambios se reflejan de inmediato en el catálogo.</p></div></div>

    <form method="POST" action="{{ route('admin.servicios.update', $actividad) }}" enctype="multipart/form-data" class="panel-form">
        @method('PUT')
        @include('admin.servicios._form')
    </form>
@endsection
