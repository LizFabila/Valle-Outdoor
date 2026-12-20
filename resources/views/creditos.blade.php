@extends('layouts.app')

@section('titulo', 'Créditos de fotos')

@php
    // Fotos de Valle de Bravo en Wikimedia Commons (requieren atribución) y de Unsplash (licencia libre).
    // Todas se redimensionaron y se ajustó su color; las CC BY-SA se comparten bajo la misma licencia.
    $creditos = [
        ['Parapente', 'Vista Valle de Bravo', 'Focelote', 'CC BY-SA 3.0', 'https://commons.wikimedia.org/wiki/File:Vista_Valle_de_Bravo.jpg', 'https://creativecommons.org/licenses/by-sa/3.0/'],
        ['Rapel', 'Cascada Velo de Novia, Valle de Bravo, México', 'Contribucion', 'CC BY 4.0', 'https://commons.wikimedia.org/wiki/File:Cascada_Velo_de_Novia,_Valle_de_Bravo,_M%C3%A9xico.jpg', 'https://creativecommons.org/licenses/by/4.0/'],
        ['Senderismo', 'DownLakeVeloNovia', 'AlejandroLinaresGarcia', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:DownLakeVeloNovia.JPG', 'https://creativecommons.org/licenses/by-sa/4.0/'],
        ['Arroyo', 'DamStreamVeloNovia', 'AlejandroLinaresGarcia', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:DamStreamVeloNovia.JPG', 'https://creativecommons.org/licenses/by-sa/4.0/'],
        ['Río', 'ApproachLakeVelo', 'AlejandroLinaresGarcia', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:ApproachLakeVelo.JPG', 'https://creativecommons.org/licenses/by-sa/4.0/'],
        ['Kayak', 'Persona en kayak amarillo', 'Unsplash', 'Licencia Unsplash', 'https://unsplash.com/photos/7ZvI9-PhbCg', 'https://unsplash.com/license'],
        ['Escalada', 'Escalada en roca', 'Unsplash', 'Licencia Unsplash', 'https://unsplash.com/photos/XZNsYUSogCE', 'https://unsplash.com/license'],
    ];
@endphp

@section('contenido')
<section class="pagina">
    <div class="contenedor" style="max-width:760px">
        <h2 class="titulo">Créditos de <span class="lima">fotos</span></h2>
        <p style="color:var(--gris);margin-top:1rem">Las fotos de Valle de Bravo vienen de Wikimedia Commons. Todas se redimensionaron y se les ajustó el color.</p>
        <div class="panel" style="margin-top:2rem">
            <ul style="list-style:none;display:grid;gap:1rem">
                @foreach ($creditos as [$uso, $titulo, $autor, $licencia, $url, $urlLicencia])
                    <li><b>{{ $uso }}:</b> <a href="{{ $url }}" target="_blank" rel="noopener">{{ $titulo }}</a>, de {{ $autor }} · <a href="{{ $urlLicencia }}" target="_blank" rel="noopener">{{ $licencia }}</a></li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
@endsection
