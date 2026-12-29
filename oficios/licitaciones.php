<?php
// Las tres secciones: carpeta => datos de la tarjeta
$secciones = [
    'fosis' => ['titulo' => 'Proyectos FOSIS', 'foto' => 'fosis.webp',
        'texto' => 'Aquí encontrarás los contratos suscritos con el Estado de Chile a través del Fondo de Solidaridad e Inversión Social (FOSIS), para la ejecución de programas de emprendimiento y empleabilidad.'],
    'sercotec' => ['titulo' => 'Proyectos SERCOTEC', 'foto' => 'sercotec.webp',
        'texto' => 'Aquí encontrarás los contratos suscritos como Agente Operador AOS con el Estado de Chile a través del Servicio de Cooperación Técnica SERCOTEC.'],
    'estados-financieros' => ['titulo' => 'Estados Financieros', 'foto' => 'estados.jpg',
        'texto' => 'Memorias anuales, balances y estados de resultados disponibles por año.'],
];
$clave = $_GET['seccion'] ?? '';
$clave = is_string($clave) && isset($secciones[$clave]) ? $clave : '';
$actual = $secciones[$clave] ?? null;
?>
<!DOCTYPE html>
<html lang="es-CL">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $actual ? $actual['titulo'] : 'Ley de Presupuestos' ?> | Senda Consultores</title>
<meta name="description" content="Senda Consultores: conectamos personas, ideas y oportunidades.">
<link rel="preload" href="css/dm.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="css/senda.css">
</head>
<body>
<header><div class="wrap bar">
<a href="index.html"><img class="logo" src="img/marca.png" alt="Senda Consultores"></a>
<button class="toggle" aria-expanded="false" aria-controls="menu" aria-label="Menú"><svg aria-hidden="true" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M3 12h18M3 18h18"/></svg></button>
<nav id="menu" aria-label="Principal">
<a href="index.html" >Inicio</a>
<a href="index.html#quienes-somos" >Nosotros</a>
<a href="index.html#trabajo" >Qué hacemos</a>
<a href="galeria.php" >Galería</a>
<a href="licitaciones.php" aria-current="page">Ley de Presupuestos</a>
<a href="contacto.php" >Contacto <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 19 19 5M6 5h13v13"/></svg></a>
</nav></div></header>

<main>
<?php if (!$actual): ?>
<div class="wrap block transparencia">
<div class="label">Transparencia</div>
<h1>Ley de Presupuestos</h1>
<p>Consulta los contratos de programas públicos y los estados financieros de Senda Consultores.</p>
<ul class="tarjetas cards">
  <?php foreach ($secciones as $id => $s): ?>
    <li>
      <article>
        <img src="img/<?= $s['foto'] ?>" alt="">
        <h2><?= $s['titulo'] ?></h2>
        <p><?= $s['texto'] ?></p>
      </article>
      <a href="licitaciones.php?seccion=<?= $id ?>" aria-label="Ingresar a <?= $s['titulo'] ?>">Ingresar</a>
    </li>
  <?php endforeach; ?>
  </ul>
</div>
<?php else: ?>
<?php include __DIR__ . '/fichas.php'; ?>
<?php endif; ?>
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
</body>
</html>
