<?php
// Las tres secciones: carpeta => datos de la tarjeta
$secciones = [
    'fosis' => ['titulo' => 'Proyectos FOSIS', 'foto' => 'fosis.jpg',
        'texto' => 'Aquí encontrarás los contratos suscritos con el Estado de Chile a través del Fondo de Solidaridad e Inversión Social (FOSIS), para la ejecución de programas de emprendimiento y empleabilidad.'],
    'sercotec' => ['titulo' => 'Proyectos SERCOTEC', 'foto' => 'sercotec.jpg',
        'texto' => 'Aquí encontrarás los contratos suscritos como Agente Operador AOS con el Estado de Chile a través del Servicio de Cooperación Técnica SERCOTEC.'],
    'estados-financieros' => ['titulo' => 'Estados Financieros', 'foto' => 'estados.jpg',
        'texto' => 'Aquí encontrarás la información financiera de la organización según lo establece el artículo N° 25 de la ley de probidad, para todos los organismos que firman contratos con el Estado de Chile.'],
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
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Lato:wght@700&family=Mulish:wght@300;400;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/estilos.css?v=3">
<link rel="stylesheet" href="css/comun.css?v=3">
</head>
<body>
<header class="cabecera">
  <a href="index.html"><img class="logo" src="img/logo.png" alt="Senda Consultores"></a>
  <button class="boton-menu" aria-expanded="false" aria-controls="menu">Menú</button>
  <nav id="menu">
    <a href="index.html">Inicio</a>
    <a href="index.html#quienes-somos">Nosotros</a>
    <a class="actual" href="licitaciones.php">Ley de Presupuestos</a>
    <a href="https://sendaconsultores.cl/webmail">Webmail</a>
    <a href="https://gestion.sendaprofesionales.cl/" target="_blank" rel="noopener">Gestión</a>
    <a href="galeria.php">Galería</a>
    <a href="contacto.php">Contacto</a>
  </nav>
</header>

<main>
<?php if (!$actual): ?>
<section class="portada" aria-label="Portada">
  <!-- FOTOS: guarde fondo-1.jpg, fondo-2.jpg y fondo-3.jpg en la carpeta img.
       Para agregar otra, copie un bloque "diapo" completo. -->
  <div class="diapo activa" style="background-image:url('img/fondo-1.jpg'),linear-gradient(120deg,#8b8f8a,#c58d63)">
    <h1>Conectamos personas, ideas y oportunidades</h1>
  </div>
  <div class="diapo" style="background-image:url('img/fondo-2.jpg'),linear-gradient(120deg,#b9ad8f,#5f8f8c)">
    <h2>Desarrollamos capacidades para innovar y emprender</h2>
  </div>
  <div class="diapo" style="background-image:url('img/fondo-3.jpg'),linear-gradient(120deg,#35757c,#8f9a45)">
    <h2>Trabajamos junto a las comunidades</h2>
  </div>

  <svg class="isotipo" viewBox="0 0 456 436" aria-hidden="true">
    <defs><clipPath id="hoja"><path id="h" d="M76 307L142 195C165 150 205 104 270 104C315 104 350 112 380 129L314 241C291 286 251 332 186 332C141 332 106 324 76 307Z"/></clipPath></defs>
    <path id="pieza" fill="#bac53b" d="M456 0H170C76 0 0 76 0 170C0 228 28 278 76 307L142 195C165 150 205 104 270 104C315 104 350 112 380 129Z"/>
    <use href="#pieza" transform="rotate(180 228 218)" style="fill:#4db8c8"/>
    <path fill="#27431f" d="M76 307L142 195C165 150 205 104 270 104C315 104 350 112 380 129L314 241C291 286 251 332 186 332C141 332 106 324 76 307Z"/>
    <image href="img/grupo.jpg" x="76" y="104" width="304" height="230" preserveAspectRatio="xMidYMid slice" clip-path="url(#hoja)"/>
  </svg>

  <div class="puntos"></div>
</section>
<div class="transparencia">
  <p>En Senda Consultores, nuestra misión está arraigada en los principios de transparencia y probidad. Es por eso que nos enorgullece cumplir rigurosamente con el Artículo N° 25 de la Ley de Presupuestos 2025 en Chile.</p>
  <p>Este compromiso se traduce en la publicación de los contratos que suscribimos con instituciones del Estado de Chile y la divulgación de nuestros estados financieros. A través de estas acciones, contribuimos de manera activa a los esfuerzos de transparencia que promueve el Estado.</p>
  <p>En un mundo donde la confianza es fundamental en las relaciones entre el sector privado y las instituciones gubernamentales, entendemos la importancia de mantener la integridad en todas nuestras operaciones. Cumplir con los requisitos legales relacionados con la transparencia en la gestión de recursos públicos es esencial para el buen funcionamiento de nuestra sociedad y para asegurar que los fondos estatales se utilicen de manera responsable.</p>
  <p>Agradecemos la confianza que depositan en nosotros y estamos comprometidos en seguir promoviendo la transparencia y la ética en todas nuestras acciones.</p>
  <ul class="tarjetas">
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
  <div class="columnas">
    <div>
      <img class="logo" src="img/logo.png" alt="Senda Consultores">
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
      <a href="#quienes-somos">Sobre nosotros</a>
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
