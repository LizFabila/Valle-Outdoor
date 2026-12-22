/* =========================================================
   reserva.js · paso 1 (horarios y total) y paso 2 (comprobante)
   ========================================================= */
(() => {
  const pesos = n => '$' + Number(n).toLocaleString('es-MX') + ' MXN';

  // ---------- Paso 1 ----------
  const form = document.getElementById('form-reserva');
  if (form) {
    const fecha = form.querySelector('[name=fecha]');
    const horario = form.querySelector('[name=horario_id]');
    const personas = form.querySelector('[name=personas]');
    const precio = Number(form.dataset.precio);

    const resumen = () => {
      const opcion = horario.selectedOptions[0];
      const libres = opcion ? Number(opcion.dataset.disponibles) : 0;
      personas.max = Math.max(1, libres);
      const p = Number(personas.value) || 0;
      document.getElementById('res-cantidad').textContent = `${pesos(precio)} × ${p}`;
      document.getElementById('res-fecha').textContent = fecha.value
        ? `${new Date(fecha.value + 'T12:00').toLocaleDateString('es-MX', { weekday: 'short', day: 'numeric', month: 'short' })} · ${horario.selectedOptions[0]?.dataset.hora || '—'}`
        : '—';
      document.getElementById('res-total').textContent = pesos(precio * p);
    };

    // Al cambiar la fecha se piden los lugares libres de cada horario.
    fecha.addEventListener('change', async () => {
      const r = await fetch(`${form.dataset.disponibilidad}?fecha=${fecha.value}`, { headers: { Accept: 'application/json' } });
      if (!r.ok) return;
      const datos = await r.json();
      const elegido = horario.selectedOptions[0]?.dataset.hora;
      // Cada salida es un registro de "horarios": el value es su id, el texto su hora.
      horario.innerHTML = datos.length
        ? datos.map(d =>
            `<option value="${d.horario_id}" data-hora="${d.horario}" data-disponibles="${d.disponibles}" ${d.disponibles <= 0 ? 'disabled' : ''} ${d.horario === elegido ? 'selected' : ''}>${d.horario} · ${d.disponibles > 0 ? d.disponibles + ' lugares' : 'agotado'}</option>`
          ).join('')
        : '<option value="" data-disponibles="0">Sin salidas este día</option>';
      resumen();
    });

    [horario, personas].forEach(el => el.addEventListener('input', resumen));
    resumen();
  }

  // ---------- Paso 2 y "Mi reserva": comprobante ----------
  document.querySelectorAll('[data-comprobante]').forEach(contenedor => {
    const input = contenedor.querySelector('input[type=file]');
    const zona = contenedor.querySelector('.zona-archivo');
    const texto = contenedor.querySelector('.zona-texto');
    const boton = contenedor.querySelector('[data-enviar]');

    input.addEventListener('change', () => {
      const f = input.files[0];
      if (!f) return;
      if (f.size > 5 * 1024 * 1024) { alert('El archivo supera 5 MB'); input.value = ''; return; }
      const miniatura = f.type.startsWith('image/') ? `<img src="${URL.createObjectURL(f)}" alt="">` : '';
      texto.innerHTML = `<span class="vista">${miniatura}<span><b style="color:var(--tinta)">${f.name}</b><br>${(f.size / 1024).toFixed(0)} KB · <span class="lima">cambiar archivo</span></span></span>`;
      zona.classList.add('lleno');
      if (boton) boton.disabled = false;
    });
  });
})();
