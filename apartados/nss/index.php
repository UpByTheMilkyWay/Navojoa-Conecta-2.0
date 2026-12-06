<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#102b3f">
  <title>Tu NSS Seguro | Navojoa Conecta 2.0</title>
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="../../botones.css">
  <link rel="stylesheet" href="../../busqueda.css">
  <link rel="stylesheet" href="../../controles-musica.css">
</head>
<body>
<!--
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
-->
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

  <main class="app">
    <header class="topbar">
      <div class="brand-copy">
        <span>CBTis 64 </span>
        <strong>NAVOJOA CONECTA 2.0</strong>
        <small>Tecnología y servicio al alcance de la comunidad</small>
      </div>
      <div class="topbar-tag">PROYECTO PAEC</div>
    </header>

    <section class="hero">
      <div class="hero-content">
        <span class="eyebrow"><span class="status-dot"></span> ORIENTACIÓN DIGITAL</span>
        <h1>Tu NSS,<br><em>sin complicaciones.</em></h1>
        <p>Aprende a obtener tu Número de Seguridad Social de forma gratuita y conoce cómo realizar tu trámite de manera segura.</p>
        <a class="hero-link" href="https://www.imss.gob.mx/tramites/imss02008" target="_blank" rel="noopener">
          Ir al trámite del IMSS <span aria-hidden="true">↗</span>

        </a>
      </div>
<div class="brand-mark">
       <img src="logo_blanco.webp"
     alt="Logo del toro"
     class="brand-logo">
</div>
</div>
    </section>
 <p style="margin:5px 0 2px 0; 
 font-weight:bold; 
 color:#142B4A;
  font-size:2px;">Video tutorial</p>
    <p style="margin:0 0 5px 0;
     font-size:5px; 
     color:#666;">Cómo solicitar tu NSS en la página oficial</p>

   <div style="width:100%; display:flex; justify-content:center; margin:20px auto;">
    <video 
        controls
        playsinline
        style="
            width:90%;
            max-width:800px;
            height:auto;
            aspect-ratio:16/9;
            object-fit:contain;
            border-radius:10px;
            background:#000;
            display:block;
        ">
        <source src="tutorial.mp4" type="video/mp4">
        Tu navegador no soporta el video.
    </video>
</div>
    </section>
 
    <nav class="menu" aria-label="Opciones de Tu NSS Seguro">
      <a class="menu-item" href="https://www.imss.gob.mx/tramites/imss02008" target="_blank" rel="noopener">
        <span class="item-icon icon-cyan">＋</span>
        <span class="item-copy"><strong>Obtener mi NSS por primera vez</strong><small>Conoce cómo solicitarlo.</small></span>
        <span class="item-arrow">↗</span>
      </a>

      <a class="menu-item" href="https://www.imss.gob.mx/tramites/imss02008" target="_blank" rel="noopener">
        <span class="item-icon icon-lime">⌕</span>
        <span class="item-copy"><strong>Olvidé mi NSS</strong><small>Aprende a recuperar tu número.</small></span>
        <span class="item-arrow">↗</span>
      </a>
    

<button class="menu-item" type="button" onclick="abrirGuia()">
    <span class="item-icon icon-violet"></span>
    <span class="item-copy">
        <strong>Guía paso a paso</strong>
        <small>Consulta las instrucciones para tu trámite</small>
    </span>
    <span class="item-arrow">›</span>
</button>

    

      <button class="menu-item" type="button" data-modal="privacy">
        <span class="item-icon icon-green">◇</span>
        <span class="item-copy"><strong>Protege tus datos</strong><small>Aprende a realizar trámites de manera segura.</small></span>
        <span class="item-arrow">＋</span>
      </button>

      
    </nav>

    <section class="activity">
      <div class="activity-symbol">↗</div>
      <div class="activity-copy">
        <strong>Actividad de este dispositivo</strong>
        <span>Visitas registradas de forma local y anónima.</span>
      </div>
      <div class="activity-count"><strong id="visit-count">0</strong><small>visitas</small></div>
    </section>
    <p class="privacy-note">No se recopilan nombres, CURP ni números de NSS.</p>

    <footer class="site-footer">
      <div class="footer-top">
        <div>
          <span class="footer-kicker">NAVOJOA CONECTA 2.0</span>
          <strong>Proyecto PAEC · CBTis 64</strong>
        </div>
        <a href="estadisticas.php" class="stats-link">Ver registro de consultas <span>↗</span></a>
      </div>
      <div class="team">
        <h3>INTEGRANTES DEL EQUIPO</h3>
        <div class="team-list">
          <span>Daniel Andres Chairez</span>
          <span>Ingrid Montserrat Castillo Hernandez</span>
          <span>Priscila Fernanda Hernandez Salazar</span>
          <span>Danna Fabiola Robles Encinas</span>
          <span>Danna Sofia Ramirez Felix</span>
        </div>
      </div>
      <p class="footer-end">Tecnología al alcance de la comunidad</p>
    </footer>
  </main>

  <dialog id="privacy">
    <div class="dialog-content">
      <button class="close" aria-label="Cerrar" type="button">×</button>
      <span class="modal-kicker">SEGURIDAD DIGITAL</span>
      <h2>Protege tus datos personales</h2>
      <ul>
        <li>Realiza tu trámite únicamente en páginas oficiales del IMSS.</li>
        <li>No compartas tu CURP ni tu NSS con personas desconocidas.</li>
        <li>Verifica que la dirección del sitio pertenezca al IMSS.</li>
        <li>Este proyecto solo te orienta; no solicita ni almacena datos personales.</li>
      </ul>
      <a class="official-link" href="https://www.imss.gob.mx/" target="_blank" rel="noopener">Ir al sitio oficial del IMSS ↗</a>
    </div>
  </dialog>
  <script src="app.js"></script>
  <div id="modalGuia" class="modal-guia">
    <div class="contenido-guia">

        <button class="cerrar-guia" onclick="cerrarGuia()">✕</button>

        <h2>Guía paso a paso</h2>
        <p>Sigue estas instrucciones para realizar tu trámite.</p>

        <div class="paso">
            <span>01</span>
            <div>
                <h3>Ingresa al portal del IMSS</h3>
                <p>Abre el sitio oficial desde tu navegador.</p>
            </div>
        </div>

        <div class="paso">
            <span>02</span>
            <div>
                <h3>Selecciona tu trámite</h3>
                <p>Elige asignación o localización del NSS.</p>
            </div>
        </div>

        <div class="paso">
            <span>03</span>
            <div>
                <h3>Prepara tus datos</h3>
                <p>Consulta los requisitos que solicita el portal.</p>
            </div>
        </div>

        <div class="paso">
            <span>04</span>
            <div>
                <h3>Sigue las instrucciones</h3>
                <p>Completa el procedimiento directamente en el IMSS.</p>
            </div>
        </div>

        <div class="paso">
            <span>05</span>
            <div>
                <h3>Consulta tu resultado</h3>
                <p>Revisa y guarda tu comprobante si el portal lo proporciona.</p>
            </div>
        </div>

        <a href="https://www.imss.gob.mx/"
           target="_blank" class="btn-portal">
            Ir al portal oficial →
        </a>

    </div>
</div>

<style>
  :root {
    --principal: #142B4A;
    --secundario: #F5EEDC;
    --botones: #315B7D;
    --fondo: #FCFAF5;
}
.modal-guia {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.65);
    z-index: 9999;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.contenido-guia {
    background: #f5f8ec;
    width: 100%;
    max-width: 750px;
    max-height: 85vh;
    overflow-y: auto;
    padding: 30px;
    border-radius: 15px;
    position: relative;
}

.cerrar-guia {
    float: right;
    border: none;
    background: #173b60;
    color: white;
    padding: 9px 13px;
    border-radius: 8px;
    cursor: pointer;
}

.contenido-guia h2 {
    color: #173b60;
    margin-bottom: 10px;
}

.paso {
    display: flex;
    align-items: center;
    gap: 18px;
    background: white;
    padding: 15px;
    border-radius: 12px;
    margin: 15px 0;
}

.paso span {
    background: #173b60;
    color: white;
    border-radius: 50%;
    min-width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

.paso h3 {
    color: #173b60;
    margin: 0 0 5px;
}

.paso p {
    margin: 0;
}

.btn-portal {
    display: inline-block;
    background: #398cc5;
    color: white;
    text-decoration: none;
    padding: 13px 20px;
    border-radius: 8px;
    margin-top: 15px;
}

@media(max-width:600px) {
    .contenido-guia {
        padding: 20px;
    }

    .paso {
        gap: 10px;
    }
}
</style>
<script src="../../botones.js"></script>
<!--<script src="../../musica.js"></script>-->
<script>
function abrirGuia() {
    document.getElementById("modalGuia").style.display = "flex";
}

function cerrarGuia() {
    document.getElementById("modalGuia").style.display = "none";
}
</script>
</body>
</html>
