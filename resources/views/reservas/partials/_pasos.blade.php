@php($nombres = [1 => '01 · Datos', 2 => '02 · Pago', 3 => '03 · Confirmación'])
<div class="indicador">
    @foreach ($nombres as $n => $texto)
        <div @class(['hecho' => $n < $paso, 'actual' => $n === $paso])>{{ $texto }}</div>
    @endforeach
</div>
