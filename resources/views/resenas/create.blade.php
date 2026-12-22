@extends('layouts.app')

@section('titulo', 'Deja tu opinión')

@push('estilos')
    <link rel="stylesheet" href="{{ asset('css/reserva.css') }}">
@endpush

@section('contenido')
<section class="pagina">
    <div class="contenedor consulta">
        <div class="etiqueta-seccion">Tu opinión</div>
        <h2 class="titulo">Cuéntanos tu <span class="lima">experiencia</span></h2>
        <p style="color:var(--gris);margin-top:1rem">Tu reseña nos ayuda a mejorar. La revisaremos antes de publicarla en el sitio.</p>

        <div class="panel" style="margin-top:2rem">
            <form method="POST" action="{{ route('resenas.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="form-grid">
                    <div class="campo">
                        <label for="nombre">Nombre</label>
                        <input id="nombre" name="nombre" maxlength="80" value="{{ old('nombre') }}" required>
                        @error('nombre') <span class="errores">{{ $message }}</span> @enderror
                    </div>
                    <div class="campo">
                        <label for="email">Correo</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required>
                        <span class="ayuda">No lo mostramos en la reseña.</span>
                        @error('email') <span class="errores">{{ $message }}</span> @enderror
                    </div>
                    <div class="campo">
                        <label for="actividad_id">Actividad</label>
                        <select id="actividad_id" name="actividad_id" required>
                            <option value="">Elige una actividad</option>
                            @foreach ($actividades as $s)
                                <option value="{{ $s->id }}" @selected(old('actividad_id') == $s->id)>{{ $s->nombre }}</option>
                            @endforeach
                        </select>
                        @error('actividad_id') <span class="errores">{{ $message }}</span> @enderror
                    </div>
                    <div class="campo">
                        <label for="calificacion">Calificación</label>
                        <select id="calificacion" name="calificacion" required>
                            @for ($n = 5; $n >= 1; $n--)
                                <option value="{{ $n }}" @selected(old('calificacion') == $n)>{{ str_repeat('★', $n) }} ({{ $n }})</option>
                            @endfor
                        </select>
                        @error('calificacion') <span class="errores">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="campo" style="margin-top:1rem">
                    <label for="comentario">Tu comentario</label>
                    <textarea id="comentario" name="comentario" rows="5" minlength="10" maxlength="1200" required>{{ old('comentario') }}</textarea>
                    @error('comentario') <span class="errores">{{ $message }}</span> @enderror
                </div>
                <div class="campo" style="margin-top:1rem">
                    <label for="foto">Foto (opcional)</label>
                    <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp">
                    @error('foto') <span class="errores">{{ $message }}</span> @enderror
                </div>
                <div class="acciones-modal">
                    <a href="{{ route('home') }}#opiniones" class="btn btn-linea">Cancelar</a>
                    <button class="btn btn-acc" type="submit">Enviar reseña <span class="flecha">→</span></button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
