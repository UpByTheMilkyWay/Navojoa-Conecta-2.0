<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#142B4A">
    <title>CURP | NAVOJOA CONECTA 2.0</title>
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

        * {
            box-sizing: border-box;
        }

        [hidden] {
            display: none !important;
        }

        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--fondo);
            color: #1e293b;
            line-height: 1.5;
        }

        .app-frame {
            max-width: 780px;
            min-height: 100vh;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            background-color: var(--fondo);
            box-shadow: 0 0 28px rgba(20, 43, 74, 0.08);
        }

        .app-header {
            background-color: var(--principal);
            color: #ffffff;
            padding: 16px 20px;
            border-bottom: 3px solid var(--botones);
        }

        .header-brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header-logo {
            width: 38px;
            height: 38px;
            border-radius: 6px;
            object-fit: cover;
            background-color: #ffffff;
            padding: 2px;
            flex-shrink: 0;
        }

        .app-title {
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 0.4px;
        }

        .header-sub {
            margin: 6px 0 0;
            font-size: 12px;
            color: var(--secundario);
        }

        .app-main {
            flex: 1;
            padding: 18px 16px 28px;
        }

        .view-head {
            margin-bottom: 14px;
        }

        .view-head h2 {
            margin: 0;
            font-size: 20px;
            color: var(--principal);
        }

        .card {
            background-color: var(--secundario);
            border: 1px solid #d6cfc0;
            border-radius: 14px;
            padding: 18px;
            margin-bottom: 14px;
        }

        .card h3 {
            margin: 0 0 6px;
            color: var(--principal);
        }

        .muted {
            margin: 0 0 14px;
            font-size: 14px;
            color: #526071;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: var(--principal);
            margin: 12px 0 5px;
        }

        input, select {
            width: 100%;
            padding: 11px 12px;
            font-size: 15px;
            font-family: inherit;
            background-color: #ffffff;
            color: #1e293b;
            border: 1px solid #b8c2cc;
            border-radius: 9px;
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--botones);
        }

        button, .btn-primary, .btn-secondary, .barra-lateral, .barra-lateral .enlace, .menu-extra-toggle {
            font-family: cursive;
        }

        .btn-primary, .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 16px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 10px;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid var(--botones);
        }

        .btn-primary {
            background-color: var(--botones);
            color: #ffffff;
        }

        .btn-primary:hover {
            background-color: var(--principal);
            border-color: var(--principal);
        }

        .btn-secondary {
            background-color: #ffffff;
            color: var(--principal);
            border-color: var(--principal);
        }

        .btn-secondary:hover {
            background-color: #ece5d2;
        }

        .btn-block {
            width: 100%;
            margin-top: 12px;
        }

        .steps {
            padding-left: 20px;
            margin: 10px 0 14px;
        }

        .steps li {
            margin-bottom: 8px;
            font-size: 14px;
        }

        .notice {
            margin-top: 12px;
            background-color: #ffffff;
            border-left: 4px solid #0f766e;
            padding: 10px 12px;
            border-radius: 6px;
            font-size: 14px;
        }

        .video-box video {
            width: 100%;
            border-radius: 10px;
            background-color: #000000;
            display: block;
        }

        .app-footer {
            min-height: 320px;
            background-color: var(--principal);
            color: var(--secundario);
            text-align: center;
            padding: 35px 20px 180px;
            font-size: 13px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .footer-integrantes {
            margin-top: 8px;
            font-size: 12px;
            line-height: 1.6;
            color: #ffffff;
            max-width: 620px;
        }

        @media (max-width: 640px) {
            .app-header {
                padding: 14px 16px;
            }

            .app-main {
                padding: 14px 12px 24px;
            }


            .app-footer {
                min-height: 340px;
                padding: 30px 16px 190px;
            }
        }
    </style>
</head>
<body>

    <div class="app-frame">

        <header class="app-header">
            <div class="header-brand">
                <img src="toros.jpeg" alt="Logo del proyecto" class="header-logo">
                <span class="app-title">NAVOJOA CONECTA 2.0</span>
            </div>
            <p class="header-sub">PAEC: Impulso 64 “Tecnología y servicio al alcance de la comunidad”</p>
        </header>

        <main class="app-main">
            <div class="view-head">
                <h2>Consulta de CURP</h2>
            </div>

            <div class="card">
                <h3>Pasos para obtener tu CURP</h3>
                <ol class="steps">
                    <li>Entra al portal oficial <strong>gob.mx/curp</strong> (el trámite es gratuito).</li>
                    <li>Busca por tu CURP o selecciona <em>Datos personales</em> con los datos de tu acta de nacimiento.</li>
                    <li>Resuelve la verificación y presiona <em>Buscar</em>.</li>
                    <li>Descarga el PDF o imprímelo.</li>
                </ol>
                <a href="https://www.gob.mx/curp/" target="_blank" rel="noopener noreferrer" class="btn-primary btn-block">
                    Ir al portal oficial gob.mx ↗
                </a>
            </div>

            <div class="card">
                <h3>Revisión rápida</h3>
                <form id="formCurpCheck" novalidate>
                    <label for="curpEdad">Edad</label>
                    <input type="number" id="curpEdad" min="1" max="120" placeholder="Ej. 17">

                    <label for="curpActa">¿Cuentas con tu acta de nacimiento?</label>
                    <select id="curpActa">
                        <option value="si">Sí, cuento con ella</option>
                        <option value="no">No, aún no la tengo</option>
                    </select>

                    <button type="submit" class="btn-secondary btn-block">Ver indicación</button>
                </form>
                <div id="curpResultado" class="notice" hidden></div>
            </div>

            <div class="card">
                <h3>Tutorial para solicitar tu CURP </h3>
                <p class="muted">Reproducción paso a paso para consultar y descargar tu CURP y CURRICULUM.</p>
                <div class="video-box">
                    <video controls preload="metadata" playsinline>
                        <source src="curptuto.mp4" type="video/mp4">
                        Tu navegador no soporta reproducción de video.
                    </video>
                </div>
            </div>
        </main>

        <footer class="app-footer">
            <strong>NAVOJOA CONECTA 2.0</strong>
            <span>PAEC: Impulso 64 “Tecnología y servicio al alcance de la comunidad”</span>
            <div class="footer-integrantes">
                MAURICIO SANCHEZ ARGUELLES · LUIS ESTEBAN CHAIREZ HUERTA · JOSE EMILIANO CLARK MURRIETA · JESUS EFRAIN VALDEZ GAMEZ · ALEJANDRO GARCIA BOJORQUEZ
            </div>
        </footer>

    </div>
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


    <script>
        function $(id) {
            return document.getElementById(id);
        }

        $("formCurpCheck").addEventListener("submit", function (e) {
            e.preventDefault();
            const edad = Number($("curpEdad").value);
            const tieneActa = $("curpActa").value === "si";
            const box = $("curpResultado");

            let msg = "";
            if (!edad || edad < 1) {
                msg = "Indica tu edad para darte una orientación más precisa.";
            } else if (edad < 18) {
                msg = "Puedes descargar tu CURP en línea; si ocupas corrección, acude con padre, madre o tutor.";
            } else {
                msg = "Puedes realizar tu consulta o descarga directamente en el portal oficial.";
            }

            msg += tieneActa
                ? " Ten a la mano tu acta de nacimiento para revisar que los datos coincidan."
                : " Consigue o revisa los datos de tu acta de nacimiento antes de iniciar.";

            box.textContent = msg;
            box.hidden = false;
        });
    </script>
    <script src="../../botones.js"></script>
   <!-- <script src="../../musica.js"></script>-->
</body>
</html>