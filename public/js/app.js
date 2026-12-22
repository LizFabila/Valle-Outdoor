/* =========================================================
   app.js · comportamiento común a todas las páginas
   ========================================================= */
(() => {
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];

  // Cabecera: transparente sobre la portada, sólida al bajar o en páginas internas.
  const cabecera = $('#cabecera');
  if (cabecera) {
    const conPortada = document.body.dataset.portada === '1';
    cabecera.classList.add('solida');
    const actualizar = () => {};
    addEventListener('scroll', actualizar, { passive: true });
    actualizar();
  }

  // Aviso flotante (mensajes "ok" / "error" de la sesión).
  const toast = $('#toast');
  if (toast && toast.textContent.trim()) {
    requestAnimationFrame(() => toast.classList.add('visible'));
    setTimeout(() => toast.classList.remove('visible'), 3500);
  }

  // Formularios que piden confirmación: <form data-confirmar="¿Seguro?">
  $$('form[data-confirmar]').forEach(f => f.addEventListener('submit', e => {
    if (!confirm(f.dataset.confirmar)) e.preventDefault();
  }));

  // Vista previa genérica de imágenes: <input data-preview="#selector">
  $$('input[type=file][data-preview]').forEach(input => input.addEventListener('change', () => {
    const archivo = input.files[0];
    const destino = $(input.dataset.preview);
    if (!archivo || !destino || !archivo.type.startsWith('image/')) return;
    const url = URL.createObjectURL(archivo);
    destino.style.backgroundImage = `url(${url})`;
    destino.classList.add('lleno');
  }));
})();

// Toda la tarjeta de actividad es clickeable: lleva a la ficha de la actividad.
document.querySelectorAll('.tarjeta[data-url]').forEach(t => {
  t.style.cursor = 'pointer';
  t.addEventListener('click', e => {
    if (e.target.closest('a,button')) return;
    window.location.href = t.dataset.url;
  });
});
