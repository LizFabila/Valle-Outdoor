<section class="bloque" id="opiniones" style="padding-top:0">
    <div class="contenedor">
        <div class="cabeza-seccion">
            <div>
                <div class="etiqueta-seccion">Opiniones</div>
                <h2>Lo que cuentan<br>quienes <span class="lima">ya fueron</span></h2>
            </div>
            <p>Solo publicamos reseñas de personas con una reserva confirmada, escritas después de su actividad.</p>
        </div>

        <div class="resenas-grid">
            <aside class="resumen-resenas">
                <div class="nota">{{ number_format($resumenResenas['promedio'], 1, ',', '') }}</div>
                <x-estrellas :valor="(int) round($resumenResenas['promedio'])" />
                <p class="total-r">{{ $resumenResenas['total'] }} reseñas verificadas</p>
                @foreach ($resumenResenas['distribucion'] as $estrellas => $cantidad)
                    <div class="barra">
                        <span>{{ $estrellas }}</span>
                        <div><i style="width:{{ $resumenResenas['total'] ? $cantidad / $resumenResenas['total'] * 100 : 0 }}%"></i></div>
                        <span>{{ $cantidad }}</span>
                    </div>
                @endforeach
                <div class="verificado">
                    <svg viewBox="0 0 20 20" aria-hidden="true"><circle cx="10" cy="10" r="9" fill="none" stroke="#A8E05F" stroke-width="1.6"/><path d="M6 10.5l2.6 2.6L14 7.6" stroke="#A8E05F" stroke-width="1.8" fill="none" stroke-linecap="round"/></svg>
                    <span>Cada reseña está ligada a un folio con pago confirmado. Se pide por correo al terminar la actividad.</span>
                </div>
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
                        <div class="autor">
                            <span class="ini">{{ $resena->iniciales() }}</span>
                            <div><b>{{ $resena->nombre }}</b><span>Reserva verificada · {{ $resena->created_at->diffForHumans() }}</span></div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>
