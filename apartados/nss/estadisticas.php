<?php
// Panel sencillo de conteo. No muestra ni almacena datos personales.
$archivo = __DIR__ . DIRECTORY_SEPARATOR . 'registro' . DIRECTORY_SEPARATOR . 'consultas.csv';
$total = 0;
$porDia = [];
if (is_file($archivo) && ($fp = fopen($archivo, 'r'))) {
    while (($fila = fgetcsv($fp)) !== false) {
        if (count($fila) >= 2) {
            $total++;
            $dia = substr($fila[0], 0, 10);
            $porDia[$dia] = ($porDia[$dia] ?? 0) + 1;
        }
    }
    fclose($fp);
}
krsort($porDia);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Registro de consultas | Tu NSS Seguro</title>
<link rel="stylesheet" href="../../botones.css">
<link rel="stylesheet" href="../../busqueda.css">
<link rel="stylesheet" href="../../controles-musica.css">
<style>

:root {
    --principal: #142B4A;
    --secundario: #F5EEDC;
    --botones: #315B7D;
    --fondo: #FCFAF5;
}
body{margin:0;background:var(--fondo);color:#263445;font-family:Arial,sans-serif}
main{max-width:650px;margin:30px auto;padding:20px}
main header{background:var(--principal);color:#fff;border-radius:12px;padding:22px;text-align:center}
main h1{font-size:22px;margin:0 0 6px}
main header p{margin:0;color:var(--secundario);font-size:13px}
main .card{background:var(--secundario);border-radius:12px;padding:20px;margin-top:16px}
main .total{font-size:42px;font-weight:bold;color:var(--principal);margin:5px 0}
main table{width:100%;border-collapse:collapse;background:#fff;border-radius:8px;overflow:hidden}
main th,main td{text-align:left;padding:12px;border-bottom:1px solid #e5e7eb;font-size:14px}
main th{background:var(--botones);color:#fff}
main a{display:inline-block;margin-top:18px;background:var(--botones);color:#fff;text-decoration:none;padding:11px 16px;border-radius:8px}
main .note{font-size:12px;color:#64748b;line-height:1.5}
@media (max-width:768px){
    main{width:100%;padding:15px}
}
@media (max-width:480px){
    main .card{padding:15px}
    main .total{font-size:36px}
    main th,main td{padding:9px;font-size:12px}
}
</style>

</head>
<body>

<div class="reproductor-flotante" id="reproductor">

    <button
        type="button"
        class="reproductor-toggle"
        id="reproductorToggle"
        aria-expanded="false"
        aria-controls="controlesMusica">
        ›
    </button>

    <div class="controles-musica" id="controlesMusica">

        <details class="volumen-menu">

            <summary
                class="boton-volumen"
                aria-label="Mostrar volumen"
                title="Volumen">
                🔊
            </summary>

            <div class="panel-volumen">

                <label for="volumenMusica"></label>

                <input
                    type="range"
                    id="volumenMusica"
                    min="0"
                    max="1"
                    step="0.01"
                    value="0.3">

            </div>

        </details>

        <div class="botones-musica">

            <button id="btnAnterior" type="button"
                aria-label="Canción anterior" title="Anterior">
                ⏮
            </button>

            <button id="btnMusica" type="button"
                aria-label="Reproducir música" title="Play / Pausa">
                ▶
            </button>

            <button id="btnSiguiente" type="button"
                aria-label="Siguiente canción" title="Siguiente">
                ⏭
            </button>

        </div>

    </div>

</div>

<div class="menu-extra" id="menuExtra">

    <button type="button"
            class="menu-extra-toggle"
            id="menuExtraToggle"
            aria-expanded="false"
            aria-controls="menuExtraOpciones">

        <span class="texto-menu"></span>
        <span class="flecha">✮</span>
    </button>

    <div class="menu-extra-opciones" id="menuExtraOpciones">

        <a href="../../acerca.php">
            ✮ Acerca
        </a>

        <a href="../../ayuda.php">
            Ayuda
        </a>

        <a href="../../index.php?cerrar=1">
            Cerrar sesión
        </a>

    </div>

</div>

   <aside class="barra-lateral" id="barraLateral">
    <nav class="menu">
        <a href="../../index.php" class="enlace">
            <span class="icono">⌂</span>
            <span class="texto">Inicio</span>
        </a>

        <a href="../../tramites.php" class="enlace activo">
            <span class="icono"></span>
            <span class="texto">Trámites</span>
        </a>

        <a href="../../comunidad.php" class="enlace">
            <span class="icono"></span>
            <span class="texto">Comunidad</span>
        </a>

        <a href="../../herramientas.php" class="enlace">
            <span class="icono"></span>
            <span class="texto">Herramientas</span>
        </a>

        <a href="../../perfil.php" class="enlace">
            <span class="icono"></span>
            <span class="texto">Perfil</span>
        </a>
    </nav>
</aside>

<main>
<header><h1>Tu NSS Seguro</h1><p>Registro anónimo de consultas</p></header>
<section class="card"><div>Consultas registradas en este sitio</div><div class="total"><?php echo (int)$total; ?></div><div class="note">Cada vez que alguien pulsa «Consultar mi trámite» se suma una consulta.</div></section>
<section class="card"><h2>Consultas por día</h2>
<?php if (!$porDia): ?>
<p>Aún no hay consultas registradas.</p>
<?php else: ?>
<table><thead><tr><th>Fecha</th><th>Consultas</th></tr></thead><tbody>
<?php foreach ($porDia as $dia => $cantidad): ?>
<tr><td><?php echo htmlspecialchars($dia, ENT_QUOTES, 'UTF-8'); ?></td><td><?php echo (int)$cantidad; ?></td></tr>
<?php endforeach; ?>
</tbody></table>
<?php endif; ?>
<p class="note">Este registro no identifica a las personas y no almacena nombres, CURP, NSS ni direcciones IP.</p>
</section>
</main>
<script src="../../botones.js"></script>
<!--<script src="../../musica.js"></script>-->
</body></html>
