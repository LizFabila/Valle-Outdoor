/* =========================================================
   admin.js · detalles del panel
   ========================================================= */
(() => {
  // En la validación, el motivo solo se exige al pulsar "Rechazar".
  const form = document.getElementById('form-validar');
  if (form) {
    const motivo = form.querySelector('[name=motivo]');
    form.querySelectorAll('button[name=accion]').forEach(b => b.addEventListener('click', () => {
      motivo.required = b.value === 'rechazar';
    }));
  }
})();
