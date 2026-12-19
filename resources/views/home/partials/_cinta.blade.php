<div class="cinta" aria-hidden="true">
    <div class="pista">
        @for ($i = 0; $i < 4; $i++)
            @foreach ($servicios as $servicio)
                <span>{{ $servicio->nombre }}</span>
            @endforeach
        @endfor
    </div>
</div>
