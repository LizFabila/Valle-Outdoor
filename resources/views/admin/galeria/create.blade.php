@extends('layouts.admin')

@section('titulo', 'Agregar foto')

@section('contenido')
    <a href="{{ route('admin.galeria.index') }}" class="volver-link">← Galería</a>
    <div class="admin-cab"><div><h2>Agregar foto</h2><p>La foto nueva aparece en primer lugar.</p></div></div>

    <form method="POST" action="{{ route('admin.galeria.store') }}" enctype="multipart/form-data" class="panel-form" style="max-width:640px">
        @include('admin.galeria._form')
    </form>
@endsection
