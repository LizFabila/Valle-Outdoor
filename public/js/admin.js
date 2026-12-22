/* =========================================================
   admin.js · detalles del panel
   ========================================================= */
(() => {
  // En la validación, el motivo solo se exige al pulsar "Rechazar".
  const form = document.getElementById('form-validar');
  if (form) {
    const motivo = form.querySelector('[name=motivo_rechazo_id]');
    form.querySelectorAll('button[name=accion]').forEach(b => b.addEventListener('click', () => {
      motivo.required = b.value === 'rechazar';
    }));
  }
})();

// Ventanas del panel (por ahora: "Nuevo servicio" dentro de la lista de servicios).
(() => {
  document.querySelectorAll('[data-abrir-modal]').forEach(b => b.addEventListener('click', () => {
    document.getElementById(b.dataset.abrirModal)?.showModal();
  }));
  document.querySelectorAll('dialog.modal-admin').forEach(d => {
    d.querySelectorAll('[data-cerrar-modal]').forEach(b => b.addEventListener('click', () => d.close()));
    // Clic fuera del recuadro también cierra.
    d.addEventListener('click', e => { if (e.target === d) d.close(); });
    // Se reabre si el formulario regresó con errores, o si se llegó con ?nuevo=1.
    if (d.hasAttribute('data-abrir-al-cargar') || new URLSearchParams(location.search).has('nuevo')) d.showModal();
  });
})();

// Zonas: la misma ventana sirve para agregar y para editar.
(() => {
  const modal = document.getElementById('modal-zona');
  const form = document.getElementById('form-zona');
  if (!modal || !form) return;
  const titulo = document.getElementById('modal-zona-titulo');

  const preparar = (accion, metodo, nombre = '', descripcion = '') => {
    form.action = accion;
    form._accion.value = accion;
    form._metodo.value = metodo;
    form._method.value = metodo;
    form.nombre.value = nombre;
    form.descripcion.value = descripcion;
    form.querySelectorAll('.errores').forEach(e => e.remove());
    titulo.textContent = metodo === 'PATCH' ? 'Editar zona' : 'Nueva zona';
    modal.showModal();
    form.nombre.focus();
  };

  document.querySelector('[data-zona-nueva]')?.addEventListener('click', () => preparar(form.dataset.accionNueva, 'POST'));
  document.querySelectorAll('[data-zona-editar]').forEach(b => b.addEventListener('click', () =>
    preparar(b.dataset.accion, 'PATCH', b.dataset.nombre, b.dataset.descripcion)));
})();
