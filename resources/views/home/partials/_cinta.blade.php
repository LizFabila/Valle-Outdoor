<div class="cinta" aria-hidden="true">
    <div class="pista">
        @for ($i = 0; $i < 4; $i++)
            @foreach ($actividades as $actividad)
                <span>{{ $actividad->nombre }}</span>
            @endforeach
        @endfor
    </div>
</div>
