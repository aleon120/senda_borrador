const boton = document.querySelector('.boton-menu');
const menu = document.getElementById('menu');
boton.addEventListener('click', () => {
  boton.setAttribute('aria-expanded', menu.classList.toggle('abierto'));
});
menu.addEventListener('click', () => {
  menu.classList.remove('abierto');
  boton.setAttribute('aria-expanded', false);
});

const diapos = document.querySelectorAll('.diapo');
if (diapos.length > 1) {
  const SEGUNDOS = 6;
  const zona = document.querySelector('.puntos');
  let actual = 0, reloj;
  const puntos = [...diapos].map((_, i) => {
    const p = document.createElement('button');
    p.setAttribute('aria-label', 'Ver imagen ' + (i + 1));
    p.onclick = () => { mostrar(i); iniciar(); };
    zona.appendChild(p);
    return p;
  });
  function mostrar(i) {
    diapos[actual].classList.remove('activa');
    puntos[actual].classList.remove('activo');
    actual = i;
    diapos[i].classList.add('activa');
    puntos[i].classList.add('activo');
  }
  function iniciar() {
    clearInterval(reloj);
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    reloj = setInterval(() => mostrar((actual + 1) % diapos.length), SEGUNDOS * 1000);
  }
  mostrar(0);
  iniciar();
}
