{{-- Formulario compartido por create y edit --}}
@csrf
<div class="form-grid">
    <div class="campo ancho">
        <label for="nombre">Nombre</label>
        <input id="nombre" name="nombre" value="{{ old('nombre', $servicio->nombre) }}" required>
        @error('nombre') <span class="errores">{{ $message }}</span> @enderror
    </div>
    <div class="campo">
        <label for="categoria">Categoría (define la foto por defecto)</label>
        <select id="categoria" name="categoria">
            @foreach ($categorias as $valor => $texto)
                <option value="{{ $valor }}" @selected(old('categoria', $servicio->categoria?->value) === $valor)>{{ $texto }}</option>
            @endforeach
        </select>
        @error('categoria') <span class="errores">{{ $message }}</span> @enderror
    </div>
    <div class="campo">
        <label for="duracion">Duración</label>
        <input id="duracion" name="duracion" placeholder="2 h" value="{{ old('duracion', $servicio->duracion) }}" required>
        @error('duracion') <span class="errores">{{ $message }}</span> @enderror
    </div>
    <div class="campo">
        <label for="precio">Precio por persona (MXN)</label>
        <input type="number" id="precio" name="precio" min="0" step="1" value="{{ old('precio', $servicio->precio ? (int) $servicio->precio : null) }}" required>
        @error('precio') <span class="errores">{{ $message }}</span> @enderror
    </div>
    <div class="campo">
        <label for="cupo">Cupo por horario</label>
        <input type="number" id="cupo" name="cupo" min="1" value="{{ old('cupo', $servicio->cupo) }}" required>
        @error('cupo') <span class="errores">{{ $message }}</span> @enderror
    </div>
    <div class="campo ancho">
        <label for="horarios_texto">Horarios (separados por coma)</label>
        <input id="horarios_texto" name="horarios_texto" placeholder="08:00, 11:00, 15:00" value="{{ old('horarios_texto', implode(', ', $servicio->horarios ?? [])) }}" required>
        @error('horarios_texto') <span class="errores">{{ $message }}</span> @enderror
        @error('horarios.*') <span class="errores">{{ $message }}</span> @enderror
    </div>
    <div class="campo ancho">
        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion" rows="3" required>{{ old('descripcion', $servicio->descripcion) }}</textarea>
        @error('descripcion') <span class="errores">{{ $message }}</span> @enderror
    </div>
    <div class="campo ancho">
        <label for="requisitos">Requisitos</label>
        <input id="requisitos" name="requisitos" placeholder="Edad mínima, peso, condición física..." value="{{ old('requisitos', $servicio->requisitos) }}">
        @error('requisitos') <span class="errores">{{ $message }}</span> @enderror
    </div>
    <div class="campo ancho">
        <label for="imagen">Foto propia (opcional)</label>
        <input type="file" id="imagen" name="imagen" accept="image/*">
        <span class="ayuda">Si no subes una, se usa la foto de la categoría.</span>
        @error('imagen') <span class="errores">{{ $message }}</span> @enderror
    </div>
    <label class="switch"><input type="checkbox" name="activo" value="1" @checked(old('activo', $servicio->activo))> Visible en el catálogo</label>
</div>
<div class="acciones-modal">
    <a href="{{ route('admin.servicios.index') }}" class="btn btn-linea">Cancelar</a>
    <button class="btn btn-acc" type="submit">Guardar servicio</button>
</div>
