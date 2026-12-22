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
                <div class="nota">{{ number_format($resumenOpiniones['promedio'], 1, ',', '') }}</div>
                <x-estrellas :valor="(int) round($resumenOpiniones['promedio'])" />
                <p class="total-r">{{ $resumenOpiniones['total'] }} reseñas</p>
                @foreach ($resumenOpiniones['distribucion'] as $estrellas => $cantidad)
                    <div class="barra">
                        <span>{{ $estrellas }}</span>
                        <div><i style="width:{{ $resumenOpiniones['total'] ? $cantidad / $resumenOpiniones['total'] * 100 : 0 }}%"></i></div>
                        <span>{{ $cantidad }}</span>
                    </div>
                @endforeach
            </aside>

            <div class="lista-resenas">
                @foreach ($opiniones as $opinion)
                    <article class="resena">
                        <div class="top">
                            <x-estrellas :valor="$opinion->calificacion" />
                            @if ($opinion->actividad)
                                <span class="actividad">{{ $opinion->actividad->nombre }}</span>
                            @endif
                        </div>
                        <blockquote>{{ $opinion->comentario }}</blockquote>
                        @if ($opinion->respuesta)
                            <div class="respuesta-publica"><b>Respuesta del equipo:</b> {{ $opinion->respuesta }}</div>
                        @endif
                        <div class="autor">
                            <span class="ini">{{ $opinion->iniciales() }}</span>
                            <div><b>{{ $opinion->nombre }}</b><span>Publicada {{ $opinion->created_at->diffForHumans() }}</span></div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>
