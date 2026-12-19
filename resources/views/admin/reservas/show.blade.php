@extends('layouts.admin')

@section('titulo', 'Validar pago '.$reserva->folio)

@section('contenido')
    <a href="{{ route('admin.reservas.index') }}" class="volver-link">← Pagos y reservas</a>

    <div class="admin-cab">
        <div>
            <h2>Validar pago · {{ $reserva->folio }}</h2>
            <p>Compara el comprobante con los datos de la reserva y con tu estado de cuenta.</p>
        </div>
        <x-estado-reserva :estado="$reserva->estado" />
    </div>

    <div class="validar-grid">
        <div>
            @if ($reserva->comprobanteEsImagen())
                <img class="comprobante-grande" src="{{ route('admin.reservas.comprobante', $reserva) }}" alt="Comprobante de {{ $reserva->folio }}">
            @elseif ($reserva->tieneComprobante())
                <p class="aviso">Archivo PDF: <a href="{{ route('admin.reservas.comprobante', $reserva) }}" target="_blank">{{ $reserva->comprobante_nombre }}</a></p>
            @endif
            <p class="ayuda" style="margin-top:.5rem">{{ $reserva->comprobante_nombre }}</p>
        </div>

        <div>
            <div class="resumen" style="margin-top:0">
                <div class="fila"><span>Cliente</span><b>{{ $reserva->nombre }}</b></div>
                <div class="fila"><span>Correo</span><span>{{ $reserva->correo }}</span></div>
                <div class="fila"><span>Teléfono</span><span>{{ $reserva->telefono }}</span></div>
                <div class="fila"><span>Actividad</span><span>{{ $reserva->servicio->nombre }}</span></div>
                <div class="fila"><span>Fecha</span><span>{{ $reserva->fecha->translatedFormat('D j \d\e M') }} · {{ $reserva->horario }}</span></div>
                <div class="fila"><span>Personas</span><span>{{ $reserva->personas }}</span></div>
                <div class="fila total"><span>Monto esperado</span><span>{{ pesos($reserva->total) }}</span></div>
            </div>

            @can('validar', $reserva)
                <p class="ayuda">Verifica que el monto, el beneficiario y la fecha del comprobante coincidan con tu estado de cuenta antes de confirmar.</p>
                <form method="POST" action="{{ route('admin.reservas.validar', $reserva) }}" id="form-validar">
                    @csrf
                    @method('PATCH')
                    <div class="campo" style="margin-top:1.2rem">
                        <label for="motivo">Motivo (solo si rechazas)</label>
                        <select id="motivo" name="motivo">
                            @foreach ($motivos as $motivo)
                                <option>{{ $motivo }}</option>
                            @endforeach
                        </select>
                        @error('motivo') <span class="errores">{{ $message }}</span> @enderror
                    </div>
                    <div class="acciones-modal">
                        <button class="btn btn-linea" name="accion" value="rechazar">Rechazar</button>
                        <button class="btn btn-acc" name="accion" value="confirmar">Confirmar pago</button>
                    </div>
                </form>
            @else
                <p class="aviso">
                    @if ($reserva->validada_en)
                        Revisado el {{ $reserva->validada_en->translatedFormat('j \d\e F, H:i') }}{{ $reserva->validador ? ' por '.$reserva->validador->name : '' }}.
                    @endif
                    {{ $reserva->motivo_rechazo }}
                </p>
            @endcan
        </div>
    </div>
@endsection
