/* =========================================================
   home.js · galería (filtros, mosaico y visor) del inicio
   ========================================================= */
(() => {
  const grid = document.getElementById('galeria-grid');
  if (!grid) return;

  const fotos = [...grid.querySelectorAll('.foto-g')];
  const filtros = [...document.querySelectorAll('#filtros-g button')];
  const visor = document.getElementById('visor');
  const vImg = document.getElementById('v-img');
  const vTxt = document.getElementById('v-txt');
  let visibles = fotos;
  let actual = 0;

  // Acomoda el mosaico de 4 columnas para que no queden huecos.
  function acomodar() {
    visibles.forEach(f => f.classList.remove('grande', 'alta'));
    const n = visibles.length;
    if (n > 2) visibles[0].classList.add('grande');
    const altas = n > 1 ? (4 - (3 + n) % 4) % 4 : 0;
    [4, 7, 2].slice(0, altas).forEach(i => visibles[i]?.classList.add('alta'));
  }

  function filtrar(categoria) {
    filtros.forEach(b => b.classList.toggle('activo', b.dataset.categoria === categoria));
    fotos.forEach(f => { f.hidden = categoria !== 'Todas' && f.dataset.categoria !== categoria; });
    visibles = fotos.filter(f => !f.hidden);
    acomodar();
  }

  function abrir(i) {
    actual = (i + visibles.length) % visibles.length;
    const f = visibles[actual];
    vImg.src = f.querySelector('img').src;
    vImg.alt = f.dataset.descripcion;
    vTxt.innerHTML = `<b>${f.dataset.descripcion}</b>${f.dataset.categoria} · ${actual + 1} de ${visibles.length}`;
    visor.classList.remove('oculto');
    document.body.style.overflow = 'hidden';
  }

  function cerrar() {
    visor.classList.add('oculto');
    document.body.style.overflow = '';
  }

  filtros.forEach(b => b.addEventListener('click', () => filtrar(b.dataset.categoria)));
  fotos.forEach(f => f.addEventListener('click', () => abrir(visibles.indexOf(f))));
  document.getElementById('v-cerrar').addEventListener('click', cerrar);
  document.getElementById('v-ant').addEventListener('click', () => abrir(actual - 1));
  document.getElementById('v-sig').addEventListener('click', () => abrir(actual + 1));
  visor.addEventListener('click', e => { if (e.target === visor) cerrar(); });
  addEventListener('keydown', e => {
    if (visor.classList.contains('oculto')) return;
    if (e.key === 'Escape') cerrar();
    if (e.key === 'ArrowRight') abrir(actual + 1);
    if (e.key === 'ArrowLeft') abrir(actual - 1);
  });

  acomodar();
})();
