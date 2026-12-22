/* =========================================================
   calendario.js · calendario de salidas del panel
   Al tocar un día se muestran sus salidas en el recuadro lateral.
   ========================================================= */
(() => {
  const dias = document.querySelectorAll('.cal-dia');
  const titulo = document.getElementById('cal-detalle-fecha');
  const lista = document.getElementById('cal-detalle-lista');
  if (!dias.length || !lista) return;

  const esc = t => String(t).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

  const mostrar = boton => {
    dias.forEach(d => d.classList.remove('elegido'));
    boton.classList.add('elegido');
    titulo.textContent = boton.dataset.fecha;

    const salidas = JSON.parse(boton.dataset.salidas || '[]');
    if (!salidas.length) {
      lista.innerHTML = '<p class="ayuda">Sin salidas programadas este día.</p>';
      return;
    }

    lista.innerHTML = salidas.map(s => {
      const pc = Math.min(100, s.confirmadas * 100 / s.cupo);
      const pp = Math.min(100 - pc, s.pendientes * 100 / s.cupo);
      const libres = Math.max(0, s.cupo - s.confirmadas - s.pendientes);
      return `
        <div class="salida-det c-${esc(s.categoria)}">
          <b>${esc(s.hora)} · ${esc(s.actividad)}</b>
          <div class="barra"><i style="width:${pc}%"></i><i class="p" style="width:${pp}%"></i></div>
          <small>${s.confirmadas} confirmadas${s.pendientes ? ` · ${s.pendientes} pendientes de pago` : ''} · ${libres} libres de ${s.cupo}</small>
          <small class="folios">${s.folios.map(esc).join(' · ')}</small>
        </div>`;
    }).join('');
  };

  dias.forEach(d => d.addEventListener('click', () => mostrar(d)));

  // Al abrir: hoy si tiene salidas; si no, el siguiente día con salidas.
  const hoy = document.querySelector('.cal-dia.hoy');
  const inicial = (hoy && hoy.classList.contains('con-salidas') ? hoy : null)
    || document.querySelector('.cal-dia.con-salidas:not(.fuera):not(.pasado)')
    || hoy;
  if (inicial) mostrar(inicial);
})();
