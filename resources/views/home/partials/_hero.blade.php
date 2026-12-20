<section class="heroe" id="inicio">
    <div class="foto" role="img" aria-label="Vista del valle desde un vuelo en parapente"></div>
        {{-- Curvas de nivel: guiño topográfico al estilo de la referencia --}}
    <svg class="curvas" viewBox="0 0 600 600" aria-hidden="true">
        <path d="M300 60c130 0 240 90 240 230S440 540 300 540 60 450 60 300 170 60 300 60z" opacity=".25"/>
        <path d="M300 100c110 0 205 80 205 195S410 505 300 505 95 420 95 300 190 100 300 100z" opacity=".35"/>
        <path d="M305 140c90 0 165 70 165 160S395 470 300 470 130 395 130 300 215 140 305 140z" opacity=".45"/>
        <path d="M310 180c70 0 125 55 125 125S370 435 300 435 165 370 165 300 240 180 310 180z" opacity=".6"/>
        <path d="M312 220c50 0 88 40 88 88S350 400 300 400 200 350 200 300 262 220 312 220z" opacity=".75"/>
        <path d="M312 258c28 0 52 22 52 50S330 365 300 365 236 335 236 302 284 258 312 258z" opacity=".9"/>
    </svg>
    <div class="contenedor">
        <div>
            <p class="sobre">Creando recuerdos al aire libre</p>
            <h1>La aventura<br><span class="lima">es</span> hoy</h1>
            <p class="bajada">Rapel, senderismo, parapente, escalada y kayak con guías certificados. Explora las actividades sin registrarte; cuando quieras reservar, crea tu cuenta y aparta tu lugar en minutos.</p>
            <div class="acciones">
                <a href="{{ route('actividades') }}" class="btn btn-acc">Ver todas las actividades <span class="flecha">→</span></a>
            </div>
        </div>
        <div class="lateral"><a href="{{ route('consulta.index') }}" class="btn btn-linea btn-claro">Consultar mi reserva</a></div>
    </div>
    <span class="scroll">Desliza</span>
</section>
