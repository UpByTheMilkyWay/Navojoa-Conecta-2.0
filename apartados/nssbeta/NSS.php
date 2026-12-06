<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Portal NSS - CBTis 64</title>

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
</style>
</head>
<body style="margin:0; font-family: Arial, sans-serif; background-color: #FCFAF5;">


<!-- BARRA SUPERIOR -->
<div style="background-color: #142B4A; color:white; padding:14px 25px; font-weight:bold; font-size:13px;">
    PAEC:IMPULSO 64 PERFIL NAVOJOA CONECTA - CBTis 64 | Portal de Consulta de NSS
</div>

<!-- TARJETA CENTRAL  -->
<div style="background:#F5EEDC; max-width:550px; margin:40px auto; padding:30px 35px; border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,0.08); text-align:center;">

    <h1 style="color:#142B4A; margin:0 0 25px 0; font-size:24px; font-family: Arial, sans-serif;">Consulta tu NSS</h1>

    <!-- BOTÓN PRINCIPAL -->
    <a href="https://www.imss.gob.mx/tramites/imss02008" target="_blank" style="display:block; background:#315B7D; color:white; padding:14px; border-radius:8px; text-decoration:none; font-weight:bold; font-size:14px; font-family: Arial, sans-serif;">
        Consultar NSS
    </a>

    <!-- VIDEO TUTORIAL -->
    <p style="margin:25px 0 2px 0; font-weight:bold; color:#142B4A; font-size:14px;">Video tutorial</p>
    <p style="margin:0 0 15px 0; font-size:11px; color:#666;">Cómo solicitar tu NSS en la página oficial</p>

    <video controls style="width:100%; border-radius:10px; background:#142B4A;">
        <source src="video_nss.mp4" type="video/mp4">
        Tu navegador no soporta el video.
    </video>
 

    <p style="margin:20px 0 0 0; font-size:11px; color:#888;">
        ⓘ Tus datos están protegidos conforme al Aviso de Privacidad.
    </p>

</div>


<footer style="margin-top:30px; padding:20px 15px; text-align:center; border-top:1px solid #ddd; background:#f8f8f8;">
  <p style="margin:0 0 10px 0; font-size:13px; font-weight:bold; color:#1a3a5a; letter-spacing:1px;">
    INTEGRANTES DEL EQUIPO
  </p>

  <div style="display:flex; flex-wrap:wrap; justify-content:center; gap:8px;">
    <span style="background:#fff; border:1px solid #dbe4ee; color:#1a3a5a; padding:6px 13px; border-radius:20px; font-size:12.5px; font-weight:600;">Daniel Andres Chairez</span>
    <span style="background:#fff; border:1px solid #dbe4ee; color:#1a3a5a; padding:6px 13px; border-radius:20px; font-size:12.5px; font-weight:600;">Ingrid Montserrat Castillo Hernandez</span>
    <span style="background:#fff; border:1px solid #dbe4ee; color:#1a3a5a; padding:6px 13px; border-radius:20px; font-size:12.5px; font-weight:600;">Priscila Fernanda Hernandez Salazar</span>
    <span style="background:#fff; border:1px solid #dbe4ee; color:#1a3a5a; padding:6px 13px; border-radius:20px; font-size:12.5px; font-weight:600;">Danna Fabiola Robles Encinas</span>
    <span style="background:#fff; border:1px solid #dbe4ee; color:#1a3a5a; padding:6px 13px; border-radius:20px; font-size:12.5px; font-weight:600;">Danna Sofia Ramirez Felix</span>
  </div>

  <p style="margin:12px 0 0 0; font-size:11px; color:#888;">
    Equipo Nss - CBTis 64 | Tus datos están protegidos conforme al Aviso de Privacidad
  </p>
</footer>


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
<script src="../../botones.js"></script>
<script src="../../musica.js"></script>
</body>
</html>