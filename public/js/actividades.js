/* =========================================================
   actividades.js · filtro por categoría del catálogo principal
   ========================================================= */
(() => {
  const botones = [...document.querySelectorAll('#filtros-actividades button')];
  const tarjetas = [...document.querySelectorAll('#grid-actividades .tarjeta')];
  if (!botones.length) return;

  botones.forEach(boton => boton.addEventListener('click', () => {
    const categoria = boton.dataset.categoria;
    botones.forEach(b => b.classList.toggle('activo', b === boton));
    tarjetas.forEach(t => { t.hidden = categoria !== 'todas' && t.dataset.categoria !== categoria; });
    // La primera tarjeta visible ocupa dos columnas, como en el catálogo completo.
    tarjetas.forEach(t => t.classList.remove('destacada'));
    tarjetas.find(t => !t.hidden)?.classList.add('destacada');
  }));
})();
