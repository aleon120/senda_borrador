<?php
// Las fotos van en img/galeria/AAAA/ (una carpeta por año)
$base = __DIR__ . '/img/galeria';
$anios = is_dir($base)
    ? array_values(array_filter(scandir($base), fn($n) => preg_match('/^\d{4}$/', $n) && is_dir("$base/$n")))
    : [];
rsort($anios);
$anio = $_GET['anio'] ?? '';
if (!in_array($anio, $anios, true)) $anio = $anios[0] ?? '';
$fotos = $anio ? array_filter(scandir("$base/$anio"), fn($n) => preg_match('/\.(jpe?g|png|webp)$/i', $n)) : [];
natcasesort($fotos);
if (!$anios) $fotos = ['fondo-1.webp','fondo-2.webp','fondo-3.webp','fosis.webp','DSC5342-scaled.webp','sercotec.webp'];
?>
<!DOCTYPE html>
<html lang="es-CL">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Galería | Senda Consultores</title>
<link rel="preload" href="css/dm.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="css/senda.css">
<style>
.galeria{max-width:1100px;margin:0 auto;padding:56px 24px;min-height:70vh;text-align:center}
.anios{display:flex;flex-wrap:wrap;justify-content:center;gap:12px;margin-bottom:32px}
.anios a{padding:8px 26px;border:2px solid var(--oscuro,#1b7f91);border-radius:30px;text-decoration:none;font-weight:600}
.anios a[aria-current]{background:var(--oscuro,#1b7f91);color:#fff}
.fotos{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:16px;list-style:none}
.fotos img{display:block;width:100%;aspect-ratio:4/3;object-fit:cover;border-radius:8px}
#visor{margin:auto;border:0;background:transparent;max-width:96vw;max-height:96vh}
#visor::backdrop{background:rgba(0,0,0,.85)}
#visor img{display:block;max-width:92vw;max-height:82vh;margin:0 auto 12px}
#visor button{display:block;margin:0 auto;padding:8px 24px;font:inherit;cursor:pointer}
</style>
</head>
<body>
<header><div class="wrap bar">
<a href="index.html"><img class="logo" src="img/marca.png" alt="Senda Consultores"></a>
<button class="toggle" aria-expanded="false" aria-controls="menu" aria-label="Menú"><svg aria-hidden="true" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M3 12h18M3 18h18"/></svg></button>
<nav id="menu" aria-label="Principal">
<a href="index.html" >Inicio</a>
<a href="index.html#quienes-somos" >Nosotros</a>
<a href="index.html#trabajo" >Qué hacemos</a>
<a href="galeria.php" aria-current="page">Galería</a>
<a href="licitaciones.php" >Ley de Presupuestos</a>
<a href="contacto.php" >Contacto <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 19 19 5M6 5h13v13"/></svg></a>
</nav></div></header>

<main class="galeria">
  <h1>Galería</h1>
    <div class="anios">
    <?php foreach ($anios as $a): ?>
      <a href="galeria.php?anio=<?= $a ?>" <?= $a === $anio ? 'aria-current="page"' : '' ?>><?= $a ?></a>
    <?php endforeach; ?>
    </div>
  <?php if (!$fotos): ?><p>Todavía no hay fotos publicadas.</p><?php endif; ?>
  <ul class="fotos">
  <?php foreach ($fotos as $f): $src = ($anio ? "img/galeria/$anio/" : "img/") . rawurlencode($f); ?>
    <li><a href="<?= $src ?>"><img src="<?= $src ?>" alt="Actividad <?= $anio ?>" loading="lazy"></a></li>
  <?php endforeach; ?>
  </ul>
  <dialog id="visor"><img alt="Foto ampliada"><button type="button">Cerrar</button></dialog>
</main>
<footer class="pie">
  <div class="wrap columnas">
    <div>
      <img class="logo" src="img/marca.png" alt="Senda Consultores">
      <p>Desarrollo e innovación socio productiva</p>
    </div>
    <div>
      <h3>Transparencia</h3>
      <a href="licitaciones.php?seccion=fosis">Proyectos FOSIS</a>
      <a href="licitaciones.php?seccion=sercotec">Proyectos SERCOTEC</a>
      <a href="licitaciones.php?seccion=estados-financieros">Estados Financieros</a>
    </div>
    <div>
      <h3>Empresa</h3>
      <a href="index.html#quienes-somos">Sobre nosotros</a>
      <a href="https://sendaconsultores.cl/webmail">Webmail</a>
      <a href="https://gestion.sendaprofesionales.cl/" target="_blank" rel="noopener">Gestión</a>
      <a href="galeria.php">Galería</a>
      <a href="contacto.php">Contacto</a>
    </div>
  </div>
  <p class="derechos">© 2026 Senda Consultores. Todos los derechos reservados.</p>
</footer>
<script src="js/sitio.js"></script>
<script>
const visor = document.getElementById('visor');
document.querySelectorAll('.fotos a').forEach(a => a.addEventListener('click', e => {
  e.preventDefault();
  visor.querySelector('img').src = a.href;
  visor.showModal();
}));
visor.addEventListener('click', () => visor.close());
</script>
</body>
</html>