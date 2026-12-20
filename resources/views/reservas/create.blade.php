@extends('layouts.app')

@section('titulo', 'Reservar '.$servicio->nombre)

@push('estilos')
    <link rel="stylesheet" href="{{ asset('css/reserva.css') }}">
@endpush

@section('contenido')
<section class="pagina-reserva">
    <div class="fondo" style="background-image:url('{{ $servicio->imagen_url }}')"></div>

    <div class="modal">
        <div class="modal-cab">
            <div class="img" style="background-image:url('{{ $servicio->imagen_url }}')"></div>
            <small>Reservar</small>
            <h3>{{ $servicio->nombre }}</h3>
            <a href="{{ route('actividades') }}" class="volver" aria-label="Volver al catálogo">&times;</a>
        </div>

        <div class="modal-cuerpo">
            @include('reservas.partials._pasos', ['paso' => 1])

            <form method="POST" action="{{ route('reservas.store', $servicio) }}" id="form-reserva"
                  data-precio="{{ $servicio->precio }}"
                  data-disponibilidad="{{ route('reservas.disponibilidad', $servicio) }}">
                @csrf
                <div class="form-grid">
                    <div class="campo">
                        <label for="fecha">Fecha</label>
                        <input type="date" id="fecha" name="fecha" min="{{ $fechaMinima }}" value="{{ old('fecha', $fechaMinima) }}" required>
                        @error('fecha') <span class="errores">{{ $message }}</span> @enderror
                    </div>
                    <div class="campo">
                        <label for="horario">Horario</label>
                        <select id="horario" name="horario" required>
                            @foreach ($disponibilidad as $h)
                                <option value="{{ $h['horario'] }}" data-disponibles="{{ $h['disponibles'] }}"
                                        @disabled($h['disponibles'] <= 0) @selected(old('horario') === $h['horario'])>
                                    {{ $h['horario'] }} · {{ $h['disponibles'] > 0 ? $h['disponibles'].' lugares' : 'agotado' }}
                                </option>
                            @endforeach
                        </select>
                        @error('horario') <span class="errores">{{ $message }}</span> @enderror
                    </div>
                    <div class="campo">
                        <label for="personas">Personas</label>
                        <input type="number" id="personas" name="personas" min="1" max="{{ $servicio->cupo }}" value="{{ old('personas', 2) }}" required>
                        @error('personas') <span class="errores">{{ $message }}</span> @enderror
                    </div>
                    <div class="campo">
                        <label for="telefono">Teléfono</label>
                        <input id="telefono" name="telefono" placeholder="10 dígitos" value="{{ old('telefono', auth()->user()->telefono) }}" required>
                        @error('telefono') <span class="errores">{{ $message }}</span> @enderror
                    </div>
                    <div class="campo">
                        <label for="nombre">Nombre completo</label>
                        <input id="nombre" name="nombre" value="{{ old('nombre', auth()->user()->name) }}" required>
                        @error('nombre') <span class="errores">{{ $message }}</span> @enderror
                    </div>
                    <div class="campo">
                        <label for="correo">Correo</label>
                        <input type="email" id="correo" name="correo" value="{{ old('correo', auth()->user()->email) }}" required>
                        <span class="ayuda">Aquí recibirás tu folio y la confirmación.</span>
                        @error('correo') <span class="errores">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="aviso"><b>Requisitos:</b> {{ $servicio->requisitos ?: 'Ninguno' }}</div>

                <div class="resumen">
                    <div class="fila"><span>{{ $servicio->nombre }}</span><span id="res-cantidad">—</span></div>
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
