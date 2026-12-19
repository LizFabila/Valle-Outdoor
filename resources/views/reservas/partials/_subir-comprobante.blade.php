{{-- Zona para elegir el comprobante. Se usa en el paso 2 y en "Mi reserva". --}}
<label class="zona-archivo" for="comprobante">
    <span class="zona-texto"><b class="lima">Selecciona tu comprobante</b><br>JPG, PNG o PDF, máximo 5 MB</span>
</label>
<input type="file" id="comprobante" name="comprobante" accept="image/*,.pdf" class="sr-only" required>
@error('comprobante') <span class="errores">{{ $message }}</span> @enderror
