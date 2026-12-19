@props(['valor' => 5])
<span {{ $attributes->class('estrellas') }} aria-label="{{ $valor }} de 5 estrellas">{{ str_repeat('★', $valor) }}<span class="vacia">{{ str_repeat('★', 5 - $valor) }}</span></span>
