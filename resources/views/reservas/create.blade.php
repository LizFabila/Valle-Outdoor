@extends('layouts.app')

@section('titulo', 'Reservar '.$actividad->nombre)

@push('estilos')
    <link rel="stylesheet" href="{{ asset('css/reserva.css') }}">
@endpush

@section('contenido')
<section class="pagina-reserva">
    <div class="fondo" style="background-image:url('{{ $actividad->imagen_url }}')"></div>

    <div class="modal">
        <div class="modal-cab">
            <div class="img" style="background-image:url('{{ $actividad->imagen_url }}')"></div>
            <small>Reservar</small>
            <h3>{{ $actividad->nombre }}</h3>
            <a href="{{ route('actividades') }}" class="volver" aria-label="Volver al catálogo">&times;</a>
        </div>

        <div class="modal-cuerpo">
            @include('reservas.partials._pasos', ['paso' => 1])

            <form method="POST" action="{{ route('reservas.store', $actividad) }}" id="form-reserva"
                  data-precio="{{ $actividad->precio }}"
                  data-disponibilidad="{{ route('reservas.disponibilidad', $actividad) }}">
                @csrf
                <div class="form-grid">
                    <div class="campo">
                        <label for="fecha">Fecha</label>
                        <input type="date" id="fecha" name="fecha" min="{{ $fechaMinima }}" value="{{ old('fecha', $fechaSugerida) }}" required>
                        @error('fecha') <span class="errores">{{ $message }}</span> @enderror
                    </div>
                    <div class="campo">
                        <label for="horario">Horario</label>
                        <select id="horario" name="horario_id" required>
                            @forelse ($disponibilidad as $h)
                                <option value="{{ $h['horario_id'] }}" data-hora="{{ $h['horario'] }}" data-disponibles="{{ $h['disponibles'] }}"
                                        @disabled($h['disponibles'] <= 0) @selected(old('horario_id') == $h['horario_id'])>
                                    {{ $h['horario'] }} · {{ $h['disponibles'] > 0 ? $h['disponibles'].' lugares' : 'agotado' }}
                                </option>
                            @empty
                                <option value="" data-disponibles="0">Sin salidas este día</option>
                            @endforelse
                        </select>
                        @error('horario_id') <span class="errores">{{ $message }}</span> @enderror
                    </div>
                    <div class="campo">
                        <label for="personas">Personas</label>
                        <input type="number" id="personas" name="personas" min="1" max="{{ $actividad->cupo_maximo }}" value="{{ old('personas', 2) }}" required>
                        @error('personas') <span class="errores">{{ $message }}</span> @enderror
                    </div>
                    <div class="campo">
                        <label for="telefono">Teléfono</label>
                        <input id="telefono" value="{{ auth()->user()->telefono }}" readonly disabled>
                    </div>
                    <div class="campo">
                        <label for="nombre">Nombre completo</label>
                        <input id="nombre" value="{{ auth()->user()->nombre_completo }}" readonly disabled>
                    </div>
                    <div class="campo">
                        <label for="correo">Correo</label>
                        <input type="email" id="correo" value="{{ auth()->user()->email }}" readonly disabled>
                        <span class="ayuda">Datos de tu cuenta. Aquí recibirás tu folio y la confirmación.</span>
                    </div>
                </div>

                <div class="aviso"><b>Requisitos:</b> {{ $actividad->requisitos_texto ?: 'Ninguno' }}</div>

                <div class="resumen">
                    <div class="fila"><span>{{ $actividad->nombre }}</span><span id="res-cantidad">—</span></div>
                    <div class="fila"><span>Fecha y hora</span><span id="res-fecha">—</span></div>
                    <div class="fila total"><span>Total a pagar</span><span id="res-total">—</span></div>
                </div>

                <div class="acciones-modal">
                    <a href="{{ route('actividades') }}" class="btn btn-linea">Cancelar</a>
                    <button class="btn btn-acc" type="submit">Continuar al pago <span class="flecha">→</span></button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection

@push('scripts')
    <script src="{{ asset('js/reserva.js') }}" defer></script>
@endpush
