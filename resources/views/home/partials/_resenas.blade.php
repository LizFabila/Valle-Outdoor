<section class="bloque" id="opiniones" style="padding-top:0">
    <div class="contenedor">
        <div class="cabeza-seccion">
            <div>
                <div class="etiqueta-seccion">Opiniones</div>
                <h2>Opiniones</h2>
            </div>
        </div>

        <div class="resenas-grid">
            <aside class="resumen-resenas">
                <div class="nota">{{ number_format($resumenResenas['promedio'], 1, ',', '') }}</div>
                <x-estrellas :valor="(int) round($resumenResenas['promedio'])" />
                <p class="total-r">{{ $resumenResenas['total'] }} reseñas</p>
                @foreach ($resumenResenas['distribucion'] as $estrellas => $cantidad)
                    <div class="barra">
                        <span>{{ $estrellas }}</span>
                        <div><i style="width:{{ $resumenResenas['total'] ? $cantidad / $resumenResenas['total'] * 100 : 0 }}%"></i></div>
                        <span>{{ $cantidad }}</span>
                    </div>
                @endforeach
            </aside>

            <div class="lista-resenas">
                @foreach ($resenas as $resena)
                    <article class="resena">
                        <div class="top">
                            <x-estrellas :valor="$resena->estrellas" />
                            @if ($resena->servicio)
                                <span class="actividad">{{ $resena->servicio->nombre }}</span>
                            @endif
                        </div>
                        <blockquote>{{ $resena->comentario }}</blockquote>
                        @if ($resena->respuesta)
                            <div class="respuesta-publica"><b>Respuesta del equipo:</b> {{ $resena->respuesta }}</div>
                        @endif
                        <div class="autor">
                            <span class="ini">{{ $resena->iniciales() }}</span>
                            <div><b>{{ $resena->nombre }}</b><span>Publicada {{ $resena->created_at->diffForHumans() }}</span></div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>
