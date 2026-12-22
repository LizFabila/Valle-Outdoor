{{-- Formulario compartido por create y edit --}}
@csrf
@php
    $diasElegidos = old('dias', $actividad->exists
        ? $actividad->horarios->where('activo', true)->pluck('dia_semana_id')->unique()->values()->all()
        : [6, 7]);
@endphp
<div class="form-grid">
    <div class="campo ancho">
        <label for="nombre">Nombre</label>
        <input id="nombre" name="nombre" value="{{ old('nombre', $actividad->nombre) }}" required>
        @error('nombre') <span class="errores">{{ $message }}</span> @enderror
    </div>
    <div class="campo">
        <label for="categoria_id">Categoría (define la foto por defecto)</label>
        <select id="categoria_id" name="categoria_id" required>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}" @selected(old('categoria_id', $actividad->categoria_id) == $categoria->id)>{{ $categoria->nombre }}</option>
            @endforeach
        </select>
        @error('categoria_id') <span class="errores">{{ $message }}</span> @enderror
    </div>
    <div class="campo">
        <label for="zona_id">Zona</label>
        <select id="zona_id" name="zona_id" required>
            @foreach ($zonas as $zona)
                <option value="{{ $zona->id }}" @selected(old('zona_id', $actividad->zona_id) == $zona->id)>{{ $zona->nombre }}</option>
            @endforeach
        </select>
        @error('zona_id') <span class="errores">{{ $message }}</span> @enderror
    </div>
    <div class="campo">
        <label for="duracion_min">Duración (minutos)</label>
        <input type="number" id="duracion_min" name="duracion_min" min="15" step="15" placeholder="120" value="{{ old('duracion_min', $actividad->duracion_min) }}" required>
        @error('duracion_min') <span class="errores">{{ $message }}</span> @enderror
    </div>
    <div class="campo">
        <label for="precio">Precio por persona (MXN)</label>
        <input type="number" id="precio" name="precio" min="0" step="1" value="{{ old('precio', $actividad->precio ? (int) $actividad->precio : null) }}" required>
        @error('precio') <span class="errores">{{ $message }}</span> @enderror
    </div>
    <div class="campo">
        <label for="cupo_maximo">Cupo por horario</label>
        <input type="number" id="cupo_maximo" name="cupo_maximo" min="1" value="{{ old('cupo_maximo', $actividad->cupo_maximo) }}" required>
        @error('cupo_maximo') <span class="errores">{{ $message }}</span> @enderror
    </div>
    <div class="campo ancho">
        <span class="etiqueta-campo">Días en que sale</span>
        <div class="dias-check">
            @foreach ($dias as $dia)
                <label><input type="checkbox" name="dias[]" value="{{ $dia->id }}" @checked(in_array($dia->id, $diasElegidos))> {{ $dia->abreviatura() }}</label>
            @endforeach
        </div>
        @error('dias') <span class="errores">{{ $message }}</span> @enderror
    </div>
    <div class="campo ancho">
        <label for="horas_texto">Horarios de salida (separados por coma)</label>
        <input id="horas_texto" name="horas_texto" placeholder="08:00, 11:00, 15:00" value="{{ old('horas_texto', implode(', ', $actividad->exists ? $actividad->horas : [])) }}" required>
        <span class="ayuda">Se crea una salida por cada combinación de día y hora.</span>
        @error('horas_texto') <span class="errores">{{ $message }}</span> @enderror
        @error('horas.*') <span class="errores">{{ $message }}</span> @enderror
    </div>
    <div class="campo ancho">
        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion" rows="3" required>{{ old('descripcion', $actividad->descripcion) }}</textarea>
        @error('descripcion') <span class="errores">{{ $message }}</span> @enderror
    </div>
    <div class="campo ancho">
        <label for="requisitos_texto">Requisitos (uno por línea)</label>
        <textarea id="requisitos_texto" name="requisitos_texto" rows="3" placeholder="Edad mínima 12 años&#10;Peso máximo 110 kg">{{ old('requisitos_texto', $actividad->exists ? $actividad->requisitos->pluck('descripcion')->implode("\n") : '') }}</textarea>
        @error('requisitos.*') <span class="errores">{{ $message }}</span> @enderror
    </div>
    <div class="campo ancho">
        <label for="imagen">Foto propia (opcional)</label>
        <input type="file" id="imagen" name="imagen" accept="image/*">
        <span class="ayuda">Si no subes una, se usa la foto de la categoría.</span>
        @error('imagen') <span class="errores">{{ $message }}</span> @enderror
    </div>
    <label class="switch"><input type="checkbox" name="activa" value="1" @checked(old('activa', $actividad->activa))> Visible en el catálogo</label>
</div>
<div class="acciones-modal">
    @if ($enModal ?? false)
        <button type="button" class="btn btn-linea" data-cerrar-modal>Cancelar</button>
    @else
        <a href="{{ route('admin.servicios.index') }}" class="btn btn-linea">Cancelar</a>
    @endif
    <button class="btn btn-acc" type="submit">Guardar servicio</button>
</div>
