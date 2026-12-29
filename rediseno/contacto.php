<?php
// Casilla de Senda que recibe los mensajes (debe ser del dominio)
$destino = 'catalina.jofre@sendaconsultores.cl';

$campo = fn($n) => is_string($_POST[$n] ?? null) ? trim($_POST[$n]) : '';
$correo = $campo('correo');
$asunto = preg_replace('/[\r\n]+/', ' ', $campo('asunto'));
$cuerpo = $campo('cuerpo');
$error = '';
$enviado = isset($_GET['enviado']);

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if ($campo('sitio_web') !== '') {            // trampa: solo la llenan los robots
        header('Location: contacto.php?enviado=1');
        exit;
    }
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = 'Escriba un correo válido.';
    } elseif (!preg_match('/^.{1,150}$/u', $asunto)) {
        $error = 'Escriba un asunto de hasta 150 caracteres.';
    } elseif ($cuerpo === '' || strlen($cuerpo) > 20000) {
        $error = 'Escriba un mensaje de hasta 5.000 caracteres.';
    } else {
        preg_match_all('/.{1,10}/u', $asunto, $m);
        $titulo = implode("\r\n ", array_map(fn($p) => '=?UTF-8?B?' . base64_encode($p) . '?=', $m[0]));
        $cabeceras = [
            'From' => "Sitio web Senda <$destino>",
            'Reply-To' => $correo,                // "Responder" va a quien escribió
            'MIME-Version' => '1.0',
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Transfer-Encoding' => '8bit',
        ];
        $texto = "Remitente: $correo\n\n" . wordwrap($cuerpo, 500);
        if (mail($destino, $titulo, $texto, $cabeceras, "-f$destino")) {
            header('Location: contacto.php?enviado=1');
            exit;
        }
        $error = 'No se pudo enviar el mensaje. Intente más tarde.';
    }
}
$h = fn($v) => htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es-CL">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Contacto | Senda Consultores</title>
<link rel="preload" href="css/dm.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="css/senda.css">
<style>
.contacto{max-width:640px;margin:0 auto;padding:56px 24px;min-height:70vh}
.contacto label{display:block;font-weight:500;margin:20px 0 6px}
.contacto input,.contacto textarea{width:100%;font:inherit;padding:12px 14px;border:1px solid #c5c9cc;border-radius:6px}
.contacto button{margin-top:24px;font:inherit;font-weight:600;background:#1f5752;color:#fff;border:0;border-radius:6px;padding:14px 36px;cursor:pointer}
.contacto .aviso{padding:14px 18px;border-radius:6px;margin-top:16px;background:#fdeceb;color:#8c1d18}
.contacto .ok{background:#e7f4ea;color:#1c5c2e}
.contacto .trampa{position:absolute;left:-9999px}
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
<a href="galeria.php" >Galería</a>
<a href="licitaciones.php" >Ley de Presupuestos</a>
<a href="contacto.php" aria-current="page">Contacto <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 19 19 5M6 5h13v13"/></svg></a>
</nav></div></header>

<main class="contacto">
  <div class="label">Contacto</div><h1>Conversemos</h1><p>Cuéntanos sobre tu proyecto o consulta.</p>
  <?php if ($enviado): ?>
    <p class="aviso ok" role="status">Gracias, su mensaje fue enviado.</p>
  <?php endif; ?>
  <?php if ($error): ?>
    <p class="aviso" role="alert"><?= $error ?></p>
  <?php endif; ?>
  <form method="post" action="contacto.php">
    <label for="correo">Su correo</label>
    <input type="email" id="correo" name="correo" required autocomplete="email" value="<?= $h($correo) ?>">
    <label for="asunto">Asunto</label>
    <input type="text" id="asunto" name="asunto" required maxlength="150" value="<?= $h($asunto) ?>">
    <label for="cuerpo">Mensaje</label>
    <textarea id="cuerpo" name="cuerpo" rows="8" required maxlength="5000"><?= $h($cuerpo) ?></textarea>
    <div class="trampa" aria-hidden="true"><input type="text" name="sitio_web" tabindex="-1" autocomplete="off"></div>
    <button type="submit">Enviar mensaje</button>
  </form>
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
