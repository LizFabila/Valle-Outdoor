{{-- Formulario compartido por create y edit --}}
@csrf
<label @class(['subida-prev', 'lleno' => $foto->exists]) id="prev-foto" for="foto"
       @if ($foto->exists) style="background-image:url('{{ $foto->url }}')" @endif>
    Haz clic para elegir una imagen (JPG o PNG)
</label>
<input type="file" id="foto" name="foto" accept="image/*" class="sr-only" data-preview="#prev-foto" @required(! $foto->exists)>
@error('foto') <span class="errores">{{ $message }}</span> @enderror

<div class="form-grid" style="margin-top:1.2rem">
    <div class="campo ancho">
        <label for="descripcion">Descripción corta</label>
        <input id="descripcion" name="descripcion" maxlength="70" placeholder="Ej. Vista del valle durante el vuelo" value="{{ old('descripcion', $foto->descripcion) }}" required>
        @error('descripcion') <span class="errores">{{ $message }}</span> @enderror
    </div>
    <div class="campo">
        <label for="categoria">Actividad</label>
        <select id="categoria" name="categoria">
            @foreach ($categorias as $categoria)
                <option @selected(old('categoria', $foto->categoria) === $categoria)>{{ $categoria }}</option>
            @endforeach
        </select>
    </div>
    <div class="campo" style="justify-content:flex-end">
        <label class="switch"><input type="checkbox" name="visible" value="1" @checked(old('visible', $foto->visible))> Visible en el inicio</label>
    </div>
</div>
<div class="acciones-modal">
    <a href="{{ route('admin.galeria.index') }}" class="btn btn-linea">Cancelar</a>
    <button class="btn btn-acc" type="submit">Guardar foto</button>
</div>
