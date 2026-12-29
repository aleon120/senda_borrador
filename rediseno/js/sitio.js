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

const photos = document.querySelectorAll('.scene');
let current = 0;
document.querySelectorAll('.controls button').forEach((button, i) => {
  button.onclick = () => {
    current = (current + (i ? 1 : -1) + photos.length) % photos.length;
    photos.forEach((photo, n) => {
      photo.classList.toggle('active', n === current);
      photo.setAttribute('aria-hidden', n !== current);
    });
    document.querySelector('.controls span').textContent = String(current + 1).padStart(2, '0');
    document.querySelector('.controls i').style.setProperty('--progress', 100 * (current + 1) / photos.length + '%');
  };
});
