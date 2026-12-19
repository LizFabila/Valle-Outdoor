@extends('layouts.admin')

@section('titulo', 'Editar foto')

@section('contenido')
    <a href="{{ route('admin.galeria.index') }}" class="volver-link">← Galería</a>
    <div class="admin-cab"><div><h2>Editar foto</h2><p>Sube otra imagen solo si quieres reemplazarla.</p></div></div>

    <form method="POST" action="{{ route('admin.galeria.update', $foto) }}" enctype="multipart/form-data" class="panel-form" style="max-width:640px">
        @method('PUT')
        @include('admin.galeria._form')
    </form>
@endsection
