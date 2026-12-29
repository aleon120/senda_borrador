const toggle = document.querySelector('.toggle');
const nav = document.querySelector('nav');
function openMenu(open) {
  nav.classList.toggle('abierto', open);
  toggle.setAttribute('aria-expanded', open);
}
toggle.onclick = () => openMenu(!nav.classList.contains('abierto'));
document.addEventListener('click', e => {
  if (!toggle.contains(e.target)) openMenu(false);
});
document.addEventListener('keydown', e => {
  if (e.key === 'Escape' && nav.classList.contains('abierto')) {
    openMenu(false);
    toggle.focus();
  }
});


const photos = [...document.querySelectorAll('.scene')];
if (photos.length > 1) {
  const controls = document.querySelector('.controls');
  const [previous, next, pause] = controls.querySelectorAll('button');
  const motion = matchMedia('(prefers-reduced-motion: reduce)');
  const delay = 5000;
  let paused = motion.matches;
  let timer;
  let current = 0;

  function schedule() {
    clearTimeout(timer);
    if (!paused && !document.hidden) timer = setTimeout(() => advance(1), delay);
  }

  function advance(step) {
    current = (current + step + photos.length) % photos.length;
    photos.forEach((photo, i) => {
      photo.classList.toggle('active', i === current);
      photo.setAttribute('aria-hidden', i !== current);
    });
    controls.querySelector('span').textContent = String(current + 1).padStart(2, '0');
    controls.style.setProperty('--progress', (current + 1) * 100 / photos.length + '%');
    schedule();
  }

  function setPaused(value) {
    paused = value;
    pause.setAttribute('aria-label', paused ? 'Reproducir presentación' : 'Pausar presentación');
    pause.querySelector('path').setAttribute('d', paused ? 'M5 2L16 9L5 16Z' : 'M4 3h3v12H4zm7 0h3v12h-3z');
    schedule();
  }

  previous.onclick = () => advance(-1);
  next.onclick = () => advance(1);
  pause.onclick = () => setPaused(!paused);
  document.addEventListener('visibilitychange', schedule);
  motion.addEventListener('change', event => setPaused(event.matches));
  setPaused(paused);
}
