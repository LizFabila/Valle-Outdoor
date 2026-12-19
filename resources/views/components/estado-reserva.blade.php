@props(['estado'])
<span {{ $attributes->class(['estado', 'e-'.$estado->value]) }}>{{ $estado->etiqueta() }}</span>
