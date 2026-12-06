<?php
session_start();
$correoUsuario = $_SESSION['correo'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#142B4A">
    <title>Currículum | NAVOJOA CONECTA 2.0</title>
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

        input, select, textarea {
            width: 100%;
            padding: 11px 12px;
            font-size: 15px;
            font-family: inherit;
            background-color: #ffffff;
            color: #1e293b;
            border: 1px solid #b8c2cc;
            border-radius: 9px;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--botones);
        }

        .invalido {
            border-color: #b91c1c !important;
        }

        .err {
            display: block;
            color: #b91c1c;
            font-size: 12px;
            font-weight: 600;
            margin-top: 3px;
        }

        button, .btn-primary, .btn-secondary, .subtab, .chip, .barra-lateral, .barra-lateral .enlace, .menu-extra-toggle {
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

        .btn-sm {
            padding: 7px 12px;
            font-size: 13px;
        }

        .two-cols {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 10px;
        }

        .subtabs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-bottom: 14px;
        }

        .subtab {
            padding: 10px;
            border-radius: 10px;
            border: 1px solid var(--principal);
            background-color: #ffffff;
            color: var(--principal);
            font-weight: 600;
            cursor: pointer;
        }

        .subtab.activo {
            background-color: var(--principal);
            color: #ffffff;
        }

        .top-actions {
            display: flex;
            gap: 8px;
            margin-bottom: 6px;
        }

        .template-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 14px;
            font-weight: 600;
            color: var(--principal);
        }

        .template-btns {
            display: flex;
            gap: 6px;
        }

        .chip {
            padding: 6px 12px;
            border-radius: 8px;
            border: 1px solid var(--principal);
            background-color: #ffffff;
            color: var(--principal);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .chip.activo {
            background-color: var(--botones);
            color: #ffffff;
            border-color: var(--botones);
        }

        .sheet-wrap {
            background-color: #e2ddd0;
            padding: 10px;
            border-radius: 12px;
        }

        .sheet {
            background-color: #ffffff;
            min-height: 380px;
            padding: 20px;
            border-radius: 6px;
            font-size: 13px;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .sheet-empty {
            text-align: center;
            color: #526071;
            padding: 60px 12px;
        }

        .cv-top {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-bottom: 12px;
        }

        .cv-pic {
            width: 72px;
            height: 72px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid var(--principal);
        }

        .cv-top h3 {
            margin: 0;
            font-size: 19px;
            color: var(--principal);
        }

        .cv-role {
            font-size: 13px;
            font-weight: 600;
            color: var(--botones);
            margin: 2px 0;
        }

        .cv-meta {
            font-size: 12px;
            color: #526071;
        }

        .cv-sec {
            margin-top: 12px;
        }

        .cv-sec h4 {
            margin: 0 0 4px;
            font-size: 13px;
            text-transform: uppercase;
            color: var(--principal);
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 2px;
        }

        .cv-sec ul {
            margin: 4px 0 0;
            padding-left: 18px;
        }

        .tpl-moderna .cv-top {
            background-color: var(--principal);
            color: #ffffff;
            padding: 16px;
            margin: -20px -20px 14px;
            border-radius: 6px 6px 0 0;
        }

        .tpl-moderna .cv-top h3,
        .tpl-moderna .cv-role,
        .tpl-moderna .cv-meta {
            color: #ffffff;
        }

        .tpl-moderna .cv-sec h4 {
            border-bottom-color: var(--botones);
        }

        .status-msg {
            text-align: center;
            font-size: 13px;
            font-weight: 600;
            color: var(--principal);
            margin: 10px 0 0;
        }

        .video-box video {
            width: 100%;
            border-radius: 10px;
            background-color: #000000;
            display: block;
        }
        /* Footer ampliado */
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
            line-height: 1.8;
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

            .two-cols {
                grid-template-columns: 1fr;
            }

            .app-footer {
                min-height: 235px;
                padding: 26px 16px 125px;
            }
        }

        @media print {
            @page { size: A4; margin: 12mm; }
            .no-print { display: none !important; }
            body { padding: 0; background: #ffffff; }
            .app-frame { max-width: none; box-shadow: none; }
            .app-main { padding: 0; }
            .sheet-wrap { padding: 0; background: none; }
            .sheet { box-shadow: none; padding: 0; }
        }
    </style>
</head>
<body>

    <div class="app-frame">

        <header class="app-header no-print">
            <div class="header-brand">
                <img src="toros.jpeg" alt="Logo del proyecto" class="header-logo">
                <span class="app-title">NAVOJOA CONECTA 2.0</span>
            </div>
            <p class="header-sub">PAEC: Impulso 64 “Tecnología y servicio al alcance de la comunidad”</p>
        </header>

        <main class="app-main">
            <div class="view-head no-print">
                <h2>Generador de Currículum</h2>
            </div>

            <div class="subtabs no-print">
                <button type="button" class="subtab activo" data-cv-tab="form">Formulario</button>
                <button type="button" class="subtab" data-cv-tab="preview">Vista previa y PDF</button>
            </div>

            <div id="cvPanelForm" class="card no-print">
                <div class="top-actions">
                    <button type="button" class="btn-secondary btn-sm" id="btnEjemploCV">Cargar ejemplo</button>
                    <button type="button" class="btn-secondary btn-sm" id="btnLimpiarCV">Limpiar</button>
                </div>

                <form id="formCV" novalidate>
                    <label for="cvNombre">Nombre completo *</label>
                    <input type="text" id="cvNombre" placeholder="Ej. Sofía López Ruiz">
                    <small class="err" id="errCvNombre"></small>

                    <label for="cvPuesto">Objetivo o puesto deseado *</label>
                    <input type="text" id="cvPuesto" placeholder="Ej. Auxiliar administrativo o atención a clientes">
                    <small class="err" id="errCvPuesto"></small>

                    <div class="two-cols">
                        <div>
                            <label for="cvTel">Teléfono *</label>
                            <input type="tel" id="cvTel" placeholder="Ej. 642 123 4567">
                            <small class="err" id="errCvTel"></small>
                        </div>
                        <div>
                            <label for="correo">Correo *</label>
                            <input
                                type="email"
                                id="correo"
                                name="correo"
                                value="<?php echo htmlspecialchars($correoUsuario, ENT_QUOTES, 'UTF-8'); ?>"
                                placeholder="Ingresa tu correo electrónico"
                            >
                            <small class="err" id="errCvEmail"></small>
                        </div>
                    </div>

                    <label for="cvCiudad">Ciudad / Dirección</label>
                    <input type="text" id="cvCiudad" placeholder="Ej. Navojoa, Sonora">

                    <label for="cvPerfil">Resumen personal *</label>
                    <textarea id="cvPerfil" rows="3" placeholder="Describe brevemente tu experiencia, actitud y lo que puedes aportar."></textarea>
                    <small class="err" id="errCvPerfil"></small>

                    <label for="cvEstudios">Escolaridad *</label>
                    <select id="cvEstudios">
                        <option value="">Selecciona escolaridad</option>
                        <option>Secundaria</option>
                        <option>Bachillerato / Preparatoria en curso</option>
                        <option>Bachillerato / Preparatoria concluido</option>
                        <option>Técnico</option>
                        <option>Licenciatura / Ingeniería</option>
                    </select>
                    <small class="err" id="errCvEstudios"></small>

                    <label for="cvExperiencia">Experiencia laboral (uno por línea)</label>
                    <textarea id="cvExperiencia" rows="3" placeholder="Ej. Cajera - Tienda local (2025)"></textarea>

                    <label for="cvHabilidades">Habilidades (separadas por coma)</label>
                    <input type="text" id="cvHabilidades" placeholder="Ej. Puntualidad, Trabajo en equipo, Excel">

                    <label for="cvFoto">Fotografía (opcional)</label>
                    <input type="file" id="cvFoto" accept="image/png,image/jpeg,image/webp">

                    <button type="button" class="btn-primary btn-block" id="btnVerPreview">Ver vista previa →</button>
                </form>
            </div>

            <div id="cvPanelPreview" hidden>
                <div class="card no-print">
                    <div class="template-row">
                        <span>Plantilla:</span>
                        <div class="template-btns">
                            <button type="button" class="chip activo" data-tpl="clasica">Clásica</button>
                            <button type="button" class="chip" data-tpl="moderna">Moderna</button>
                        </div>
                    </div>
                </div>

                <div class="sheet-wrap">
                    <div id="cvHoja" class="sheet tpl-clasica"></div>
                </div>

                <p id="cvEstado" class="status-msg no-print"></p>

                <div class="two-cols no-print">
                    <button type="button" class="btn-primary" id="btnGuardarPDF">Guardar como PDF</button>
                    <button type="button" class="btn-secondary" id="btnImprimir">Imprimir</button>
                </div>
            </div>

            <div class="card no-print">
                <h3>Tutorial para crear un CURRICULUM</h3>
                <p class="muted">Reproducción paso a paso para llenar y exportar tu currículum y curp.</p>
                <div class="video-box">
                    <video controls preload="metadata" playsinline>
                        <source src="cvtuto.mp4" type="video/mp4">
                        Tu navegador no soporta reproducción de video.
                    </video>
                </div>
            </div>
        </main>

        <footer class="app-footer no-print">
            <strong>NAVOJOA CONECTA 2.0</strong>
            <span>PAEC: Impulso 64 “Tecnología y servicio al alcance de la comunidad”</span>
            <div class="footer-integrantes">
                MAURICIO SANCHEZ ARGUELLES · LUIS ESTEBAN CHAIREZ HUERTA · JOSE EMILIANO CLARK MURRIETA · JESUS EFRAIN VALDEZ GAMEZ · ALEJANDRO GARCIA BOJORQUEZ
            </div>
        </footer>

    </div>
<!--
    <div class="reproductor-flotante no-print" id="reproductor">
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
                    ⏮️
                </button>

                <button id="btnMusica" type="button"
                    aria-label="Reproducir música" title="Play / Pausa">
                    ▶️
                </button>

                <button id="btnSiguiente" type="button"
                    aria-label="Siguiente canción" title="Siguiente">
                    ⏭️
                </button>
            </div>
        </div>
    </div>-->

    <div class="menu-extra no-print" id="menuExtra">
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

    <aside class="barra-lateral no-print" id="barraLateral">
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

        const correoSesion = <?php echo json_encode($correoUsuario, JSON_UNESCAPED_UNICODE); ?>;
        let fotoActual = null;
        let plantillaActual = "clasica";

        function cambiarSubtabCV(tab) {
            $("cvPanelForm").hidden = (tab !== "form");
            $("cvPanelPreview").hidden = (tab !== "preview");
            document.querySelectorAll("[data-cv-tab]").forEach(function (b) {
                b.classList.toggle("activo", b.dataset.cvTab === tab);
            });
            if (tab === "preview") renderCV();
        }

        document.querySelectorAll("[data-cv-tab]").forEach(function (btn) {
            btn.addEventListener("click", function () {
                cambiarSubtabCV(btn.dataset.cvTab);
            });
        });

        $("btnVerPreview").addEventListener("click", function () {
            cambiarSubtabCV("preview");
            window.scrollTo({ top: 0, behavior: "smooth" });
        });

        document.querySelectorAll("[data-tpl]").forEach(function (chip) {
            chip.addEventListener("click", function () {
                plantillaActual = chip.dataset.tpl;
                document.querySelectorAll("[data-tpl]").forEach(function (c) {
                    c.classList.toggle("activo", c === chip);
                });
                renderCV();
            });
        });

        function esc(txt) {
            const d = document.createElement("div");
            d.textContent = txt;
            return d.innerHTML;
        }

        function renderCV() {
            const hoja = $("cvHoja");
            hoja.className = "sheet tpl-" + plantillaActual;

            const nombre = $("cvNombre").value.trim();
            const puesto = $("cvPuesto").value.trim();
            const tel = $("cvTel").value.trim();
            const email = $("correo").value.trim();
            const ciudad = $("cvCiudad").value.trim();
            const perfil = $("cvPerfil").value.trim();
            const estudios = $("cvEstudios").value;
            const exp = $("cvExperiencia").value.split(/\r?\n/).map(s => s.trim()).filter(Boolean);
            const hab = $("cvHabilidades").value.split(/[,;\n]+/).map(s => s.trim()).filter(Boolean);

            if (!nombre && !puesto && !tel && !email && !perfil && !estudios && !exp.length && !hab.length && !fotoActual) {
                hoja.innerHTML = '<div class="sheet-empty">Completa el formulario para ver la vista previa de tu currículum.</div>';
                return;
            }

            const meta = [tel, email, ciudad].filter(Boolean).map(esc).join(" · ");
            const foto = fotoActual ? `<img src="${fotoActual}" alt="Foto" class="cv-pic">` : "";

            let secciones = "";
            if (perfil) secciones += `<div class="cv-sec"><h4>Perfil</h4><p>${esc(perfil)}</p></div>`;
            if (estudios) secciones += `<div class="cv-sec"><h4>Escolaridad</h4><p>${esc(estudios)}</p></div>`;
            if (exp.length) secciones += `<div class="cv-sec"><h4>Experiencia</h4><ul>${exp.map(i => `<li>${esc(i)}</li>`).join("")}</ul></div>`;
            if (hab.length) secciones += `<div class="cv-sec"><h4>Habilidades</h4><p>${hab.map(esc).join(" · ")}</p></div>`;

            hoja.innerHTML = `
                <div class="cv-top">
                    ${foto}
                    <div>
                        <h3>${esc(nombre || "Nombre completo")}</h3>
                        ${puesto ? `<div class="cv-role">${esc(puesto)}</div>` : ""}
                        <div class="cv-meta">${meta}</div>
                    </div>
                </div>
                ${secciones}
            `;
        }

        ["cvNombre", "cvPuesto", "cvTel", "correo", "cvCiudad", "cvPerfil", "cvEstudios", "cvExperiencia", "cvHabilidades"].forEach(function (id) {
            $(id).addEventListener("input", renderCV);
            $(id).addEventListener("change", renderCV);
        });

        $("cvFoto").addEventListener("change", function (e) {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function () {
                fotoActual = reader.result;
                renderCV();
            };
            reader.readAsDataURL(file);
        });

        $("btnEjemploCV").addEventListener("click", function () {
            $("cvNombre").value = "Diego Alejandro Vega";
            $("cvPuesto").value = "Soporte técnico básico / Atención a clientes";
            $("cvTel").value = "642 456 7890";
            if (!$("correo").value.trim()) {
                $("correo").value = correoSesion || "diego.vega@gmail.com";
            }
            $("cvCiudad").value = "Navojoa, Sonora";
            $("cvPerfil").value = "Estudiante responsable con facilidad para aprender, apoyar en tareas administrativas y atender al público.";
            $("cvEstudios").value = "Bachillerato / Preparatoria en curso";
            $("cvExperiencia").value = "Apoyo administrativo - Centro comunitario (2025)";
            $("cvHabilidades").value = "Puntualidad, Organización, Trabajo en equipo, Ofimática";
            renderCV();
            cambiarSubtabCV("preview");
        });

        $("btnLimpiarCV").addEventListener("click", function () {
            $("formCV").reset();
            $("correo").value = correoSesion;
            fotoActual = null;
            renderCV();
        });

        function validarCV() {
            const reglas = [
                { id: "cvNombre", err: "errCvNombre", msg: "Ingresa tu nombre." },
                { id: "cvPuesto", err: "errCvPuesto", msg: "Indica el puesto o área de interés." },
                { id: "cvTel", err: "errCvTel", msg: "Ingresa un teléfono." },
                { id: "correo", err: "errCvEmail", msg: "Ingresa un correo." },
                { id: "cvPerfil", err: "errCvPerfil", msg: "Escribe un breve resumen." },
                { id: "cvEstudios", err: "errCvEstudios", msg: "Selecciona tu escolaridad." }
            ];

            let ok = true;
            reglas.forEach(function (r) {
                const vacio = $(r.id).value.trim() === "";
                $(r.id).classList.toggle("invalido", vacio);
                $(r.err).textContent = vacio ? r.msg : "";
                if (vacio) ok = false;
            });

            if (!ok) cambiarSubtabCV("form");
            return ok;
        }

        function exportar(comoPDF) {
            if (!validarCV()) return;
            renderCV();
            $("cvEstado").textContent = comoPDF
                ? "En la ventana de impresión selecciona «Guardar como PDF»."
                : "";
            const prevTitle = document.title;
            const base = $("cvNombre").value.trim().replace(/\s+/g, "_") || "Curriculum";
            document.title = "CV_" + base;
            window.print();
            document.title = prevTitle;
        }

        $("btnGuardarPDF").addEventListener("click", function () { exportar(true); });
        $("btnImprimir").addEventListener("click", function () { exportar(false); });

        renderCV();
    </script>
    <script src="../../botones.js"></script>
    <!--<script src="../../musica.js"></script>-->
</body>
</html>