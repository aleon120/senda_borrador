<?php
// Tarjetas de cada sección. Usa $clave y $actual, definidos en licitaciones.php
$raiz = "licitaciones/$clave";
$base = __DIR__ . "/$raiz";
$formato = ['fosis' => 'Código: {d}', 'sercotec' => '{d} {a}', 'estados-financieros' => 'Año {a}'][$clave];
$url = fn($r) => implode('/', array_map('rawurlencode', explode('/', $r)));
$esPdf = fn($n) => strtolower(substr($n, -4)) === '.pdf';
// "2026-03_Título_Detalle" -> título y detalle (la fecha inicial es opcional)
$partes = fn($n) => array_map('htmlspecialchars',
    array_pad(explode('_', preg_replace('/^\d{4}-\d{2}[-_ ]*/', '', $n), 2), 2, ''));

$anios = is_dir($base) ? array_values(array_filter(scandir($base), fn($n) => preg_match('/^\d{4}$/', $n))) : [];
rsort($anios);

// ¿Se abrió una carpeta? (solo se aceptan carpetas que existen)
$pedida = is_string($_GET['carpeta'] ?? null) ? $_GET['carpeta'] : '';
[$a, $c] = array_pad(explode('/', $pedida, 2), 2, '');
$abierta = in_array($a, $anios, true) && !in_array($c, ['', '.', '..'], true)
    && in_array($c, scandir("$base/$a"), true) && is_dir("$base/$a/$c");
?>
<style>
.fichas{max-width:748px;margin:0 auto;padding:48px 24px 72px;min-height:65vh;font-family:Mulish,Arial,sans-serif}
.fichas h1{font-size:1.6rem;margin:12px 0 28px}
.grilla{list-style:none;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px;margin-bottom:32px;align-items:start}
.grilla h3{font-size:1.1rem;font-weight:400;color:#2a2d47;overflow-wrap:anywhere}
.caja{box-shadow:0 2px 18px rgba(0,0,0,.08)}
.caja img{display:block;width:100%;aspect-ratio:6/7;object-fit:cover}
.caja div{padding:24px 26px}
.caja p{font-size:.85rem;margin:10px 0 18px;overflow-wrap:anywhere}
.fosis .grilla h3{font-size:.85rem;min-height:3.3em;margin-bottom:6px}
.fosis .caja img{aspect-ratio:5/4}
.boton{display:inline-block;background:#008ee6;color:#fff;font-weight:700;font-size:.85rem;text-decoration:none;padding:9px 14px;border-radius:2px}
.boton.anterior{background:#66906d}
@media (max-width:760px){.grilla{grid-template-columns:1fr;max-width:300px;margin-inline:auto}}
</style>

<?php if ($abierta): ?>
<div class="listado">
  <p><a href="licitaciones.php?seccion=<?= $clave ?>">Volver a <?= $actual['titulo'] ?></a></p>
  <h1><?= $partes($c)[0] ?></h1>
  <ul>
  <?php foreach (array_filter(scandir("$base/$a/$c"), $esPdf) as $f): ?>
    <li><a href="<?= $url("$raiz/$a/$c/$f") ?>" target="_blank" rel="noopener">
      <span><?= htmlspecialchars(substr($f, 0, -4)) ?></span><small>PDF</small></a></li>
  <?php endforeach; ?>
  </ul>
</div>
<?php else: ?>
<div class="fichas <?= $clave ?>">
  <p><a href="licitaciones.php">Volver a Ley de Presupuestos</a></p>
  <h1><?= $actual['titulo'] ?></h1>
  <?php if (!$anios): ?><p>Por ahora no hay documentos publicados.</p><?php endif; ?>
  <?php foreach ($anios as $i => $anio):
      $items = array_filter(scandir("$base/$anio"), fn($n) => stripos($n, 'prueba') === false && $n[0] !== '.' && ($esPdf($n) || is_dir("$base/$anio/$n")));
      rsort($items, SORT_NATURAL | SORT_FLAG_CASE); ?>
  <h2><?= $anio ?></h2>
  <?php if (!$items): ?><p>Sin documentos publicados para este año.</p><?php endif; ?>
  <ul class="grilla">
    <?php foreach ($items as $n):
        $carpeta = is_dir("$base/$anio/$n");
        $nombre = $carpeta ? $n : substr($n, 0, -4);
        [$titulo, $detalle] = $partes($nombre);
        // Foto con el mismo nombre del documento; si no hay, la de la sección
        $foto = "img/{$actual['foto']}";
        foreach (['jpg', 'JPG', 'jpeg', 'png'] as $ext) {
            if (is_file("$base/$anio/$nombre.$ext")) { $foto = $url("$raiz/$anio/$nombre.$ext"); break; }
        }
        $enlace = $carpeta
            ? "licitaciones.php?seccion=$clave&amp;carpeta=" . rawurlencode("$anio/$n")
            : $url("$raiz/$anio/$n"); ?>
    <li>
      <?php if ($clave === 'fosis'): ?><h3><?= $titulo ?></h3><?php endif; ?>
      <article class="caja">
        <img src="<?= $foto ?>" alt="">
        <div>
          <?php if ($clave !== 'fosis'): ?><h3><?= $titulo ?></h3><?php endif; ?>
          <p><?= str_replace(['{d}', '{a}'], [$detalle, $anio], $formato) ?></p>
          <a class="boton <?= $clave === 'sercotec' && $i > 0 ? 'anterior' : '' ?>" href="<?= $enlace ?>"
             <?= $carpeta ? '' : 'target="_blank" rel="noopener"' ?>><?= $carpeta ? 'Ingresar' : 'Descargar' ?></a>
        </div>
      </article>
    </li>
    <?php endforeach; ?>
  </ul>
  <?php endforeach; ?>
</div>
<?php endif; ?>