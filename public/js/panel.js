/* =========================================================
   panel.js · interacción de las gráficas del resumen
   - Dona: al pasar el cursor se resalta la porción y su fila de la leyenda.
   - Cilindros y prismas: la animación está en panel.css (:hover).
   ========================================================= */
(() => {
  const dona = document.getElementById('dona');
  const info = document.getElementById('dona-info');
  if (!dona || !info) return;

  const porciones = JSON.parse(dona.dataset.porciones || '[]');
  const total = porciones.reduce((s, p) => s + p.total, 0) || 1;
  const filas = document.querySelectorAll('.leyenda li');
  const textoBase = info.textContent;

  const resaltar = estado => {
    filas.forEach(f => f.classList.toggle('activa', f.dataset.estado === estado));
    dona.classList.toggle('con-foco', !!estado);
    const p = porciones.find(x => x.estado === estado);
    info.innerHTML = p ? `<b>${p.total}</b> ${p.etiqueta} · ${p.pct}%` : textoBase;
  };

  // La dona está inclinada (rotateX), así que el eje vertical se ve achatado.
  const INCLINACION = Math.cos(52 * Math.PI / 180);
  dona.addEventListener('mousemove', e => {
    const r = dona.getBoundingClientRect();
    const x = e.clientX - (r.left + r.width / 2);
    const y = (e.clientY - (r.top + r.height / 2)) / INCLINACION;
    // Ángulo medido desde arriba, en sentido horario (como conic-gradient).
    const grados = (Math.atan2(x, -y) * 180 / Math.PI + 360) % 360;
    let acumulado = 0;
    const p = porciones.find(p => (acumulado += p.total * 360 / total) >= grados);
    resaltar(p?.estado);
  });
  dona.addEventListener('mouseleave', () => resaltar(null));
  filas.forEach(f => {
    f.addEventListener('mouseenter', () => resaltar(f.dataset.estado));
    f.addEventListener('mouseleave', () => resaltar(null));
  });
})();
