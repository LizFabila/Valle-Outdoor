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
            @php $pago = $reserva->ultimoPago; @endphp
            @if ($pago?->esImagen())
                <img class="comprobante-grande" src="{{ route('admin.reservas.comprobante', $reserva) }}" alt="Comprobante de {{ $reserva->folio }}">
            @elseif ($pago)
                <p class="aviso">Archivo PDF: <a href="{{ route('admin.reservas.comprobante', $reserva) }}" target="_blank">{{ $pago->comprobante_nombre }}</a></p>
            @endif
            @if ($pago)
                <p class="ayuda" style="margin-top:.5rem">{{ $pago->comprobante_nombre }} · subido {{ $pago->created_at->diffForHumans() }}@if ($reserva->pagos->count() > 1) · intento {{ $reserva->pagos->count() }}@endif</p>
            @endif
        </div>

        <div>
            <div class="resumen" style="margin-top:0">
                <div class="fila"><span>Cliente</span><b>{{ $reserva->cliente->nombre_completo }}</b></div>
                <div class="fila"><span>Correo</span><span>{{ $reserva->cliente->email }}</span></div>
                <div class="fila"><span>Teléfono</span><span>{{ $reserva->cliente->telefono }}</span></div>
                <div class="fila"><span>Actividad</span><span>{{ $reserva->actividad->nombre }}</span></div>
                <div class="fila"><span>Fecha</span><span>{{ $reserva->fecha->translatedFormat('D j \d\e M') }} · {{ $reserva->hora }}</span></div>
                <div class="fila"><span>Personas</span><span>{{ $reserva->cantidad_personas }}</span></div>
                <div class="fila total"><span>Monto esperado</span><span>{{ pesos($reserva->total) }}</span></div>
            </div>

            @can('validar', $reserva)
                <p class="ayuda">Verifica que el monto, el beneficiario y la fecha del comprobante coincidan con tu estado de cuenta antes de confirmar.</p>
                <form method="POST" action="{{ route('admin.reservas.validar', $reserva) }}" id="form-validar">
                    @csrf
                    @method('PATCH')
                    <div class="campo" style="margin-top:1.2rem">
                        <label for="motivo">Motivo (solo si rechazas)</label>
                        <select id="motivo" name="motivo_rechazo_id">
                            @foreach ($motivos as $motivo)
                                <option value="{{ $motivo->id }}">{{ $motivo->descripcion }}</option>
                            @endforeach
                        </select>
                        @error('motivo_rechazo_id') <span class="errores">{{ $message }}</span> @enderror
                    </div>
                    <div class="acciones-modal">
                        <button class="btn btn-linea" name="accion" value="rechazar">Rechazar</button>
                        <button class="btn btn-acc" name="accion" value="confirmar">Confirmar pago</button>
                    </div>
                </form>
            @else
                <p class="aviso">
                    @if ($pago?->revisado_en)
                        Revisado el {{ $pago->revisado_en->translatedFormat('j \d\e F, H:i') }}{{ $pago->revisor ? ' por '.$pago->revisor->nombre : '' }}.
                    @endif
                    {{ $reserva->motivo_rechazo }}
                </p>
            @endcan
        </div>
    </div>
@endsection
