<?php
ob_start();

date_default_timezone_set('America/Hermosillo');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$urlBase = basename($_SERVER['PHP_SELF'] ?? 'gmail.php');

function longitudTexto($texto) {
    return function_exists('mb_strlen')
        ? mb_strlen($texto, 'UTF-8')
        : strlen($texto);
}

/* NAVEGACIÓN DE SESIÓN Y NOMBRE DE BIENVENIDA */

$errorBienvenida = '';

if (isset($_GET['cambiar_nombre'])) {
    unset($_SESSION['nc2_nombre']);
    header('Location: ' . $urlBase);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['nombre'])) {
    $nombreIngresado = is_string($_POST['nombre']) ? trim($_POST['nombre']) : '';

    if ($nombreIngresado === '') {
        $errorBienvenida = 'Por favor escribe tu nombre para ingresar.';
    } elseif (longitudTexto($nombreIngresado) > 60) {
        $errorBienvenida = 'El nombre no puede superar los 60 caracteres.';
    } else {
        $_SESSION['nc2_nombre'] = $nombreIngresado;
        header('Location: ' . $urlBase);
        exit;
    }
}

if (isset($_GET['nombre']) && is_string($_GET['nombre'])) {
    $nombreUrl = trim($_GET['nombre']);
    if ($nombreUrl !== '' && longitudTexto($nombreUrl) <= 60) {
        $_SESSION['nc2_nombre'] = $nombreUrl;
        header('Location: ' . $urlBase);
        exit;
    }
}

$nombre = is_string($_SESSION['nc2_nombre'] ?? null) ? $_SESSION['nc2_nombre'] : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#142B4A">
<title>Correo electrónico | Navojoa Conecta 2.0</title>
<link rel="stylesheet" href="../../botones.css">
<link rel="stylesheet" href="../../busqueda.css">
<link rel="stylesheet" href="../../controles-musica.css">

<style>

:root {
    --color-primary: #142B4A;
    --color-secondary: #F5EEDC;
    --color-btn: #315B7D;
    --color-btn-hover: #1E3A5A;
    --color-bg: #FCFAF5;
    --white: #FFFFFF;
    --ink-dark: #142B4A;
    --shadow: 0 5px 18px rgba(20, 43, 74, 0.09);

    /* Alias compatibles con busqueda.css */
    --principal: #142B4A;
    --secundario: #F5EEDC;
    --botones: #315B7D;
}

* {
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
    scroll-padding-top: 88px;
    -webkit-text-size-adjust: 100%;
}

body {
    margin: 0;
    padding: 0;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    background: var(--color-bg);
    color: var(--ink-dark);
    font-family: Arial, sans-serif;
    line-height: 1.65;
    overflow-x: hidden;
}

img, video, iframe {
    max-width: 100%;
}

button, input, textarea {
    font: inherit;
}

#scroll-progress {
    display: block;
    position: fixed;
    top: 0;
    left: 0;
    width: 0;
    height: 4px;
    background: linear-gradient(90deg, #F5EEDC 0%, #315B7D 60%, #142B4A 100%);
    z-index: 9999;
    transition: width 0.12s ease-out;
    box-shadow: 0 1px 4px rgba(20, 43, 74, 0.3);
}

.logo-esquina {
    position: fixed;
    top: 10px;
    left: 14px;
    z-index: 1150;
    width: 54px;
    height: 54px;
    border-radius: 50%;
    overflow: hidden;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: var(--white);
    border: 2px solid var(--color-secondary);
    box-shadow: 0 4px 14px rgba(20, 43, 74, 0.28);
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
}

.logo-esquina:hover {
    transform: scale(1.06);
    border-color: var(--color-btn);
    box-shadow: 0 6px 18px rgba(20, 43, 74, 0.36);
}

.logo-esquina:focus-visible {
    outline: 2px solid var(--color-btn);
    outline-offset: 2px;
}

.logo-esquina img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

@keyframes marqueeScroll {
    0% { transform: translateX(0%); }
    100% { transform: translateX(-50%); }
}

.marquee-wrap {
    background: var(--color-primary);
    color: var(--color-secondary);
    padding: 10px 16px 10px 84px;
    overflow: hidden;
    white-space: nowrap;
    position: relative;
    user-select: none;
    font-size: 12px;
    font-weight: bold;
    letter-spacing: 2px;
    border-bottom: 1px solid rgba(245, 238, 220, 0.16);
}

.marquee-track {
    display: inline-flex;
    width: max-content;
    animation: marqueeScroll 28s linear infinite;
    will-change: transform;
}

.marquee-wrap:hover .marquee-track {
    animation-play-state: paused;
}

.marquee-track span {
    padding: 0 18px;
}

header {
    background: var(--color-primary);
    color: var(--color-bg);
    padding: 46px 6% 46px max(6%, 88px);
    border-bottom: 5px solid var(--color-btn);
}

.header-container {
    max-width: 1100px;
    margin: auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 25px;
}

.brutal-badge {
    display: inline-block;
    background: var(--color-secondary);
    color: var(--color-primary);
    padding: 8px 14px;
    font-size: 12px;
    font-weight: bold;
    margin-bottom: 18px;
    border-radius: 4px;
}

header h1 {
    font-size: clamp(32px, 5vw, 56px);
    line-height: 1.15;
    margin: 0 0 16px;
    letter-spacing: -1px;
}

.stroke-word {
    display: inline-block;
    background: var(--color-secondary);
    color: var(--color-primary);
    padding: 3px 12px;
    border-radius: 4px;
}

.subtitle {
    display: inline-block;
    background: var(--color-secondary);
    color: var(--color-primary);
    padding: 9px 14px;
    margin: 0;
    font-weight: bold;
    border-radius: 4px;
}

.kinetic-stamp {
    width: 115px;
    height: 115px;
    min-width: 115px;
    border: 4px solid var(--color-secondary);
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    animation: stampSpin 22s linear infinite;
    transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s ease;
    cursor: pointer;
}

.kinetic-stamp:hover {
    animation-play-state: paused;
    transform: scale(1.12) rotate(12deg);
    box-shadow: 0 0 25px rgba(245, 238, 220, 0.5);
}

.stamp-core {
    background: var(--color-btn);
    color: white;
    padding: 20px;
    border-radius: 50%;
    border: 2px solid white;
    font-size: 28px;
    line-height: 1;
}

.top-nav {
    background: var(--color-secondary);
    border-bottom: 2px solid var(--color-primary);
    position: sticky;
    top: 0;
    z-index: 950;
    box-shadow: 0 3px 12px rgba(20, 43, 74, 0.08);
}

.nav-container {
    max-width: 1180px;
    margin: auto;
    padding: 12px 20px 12px max(20px, 84px);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.nav-links {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.top-nav .nav-links a {
    display: inline-flex;
    align-items: center;
    background: var(--color-btn);
    color: white;
    text-decoration: none;
    padding: 9px 14px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: bold;
    transition: background-color 0.2s ease, transform 0.2s ease;
}

.top-nav .nav-links a:hover {
    background: var(--color-btn-hover);
    transform: translateY(-1px);
}

.nav-status {
    background: var(--color-primary);
    color: var(--color-secondary);
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: bold;
    white-space: nowrap;
}

.nav-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.menu-extra {
    position: relative;
    display: inline-flex;
    align-items: center;
}

.menu-extra-toggle {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--color-primary);
    color: var(--color-secondary);
    border: 2px solid var(--color-primary);
    border-radius: 6px;
    padding: 7px 13px;
    font-size: 12px;
    font-weight: bold;
    cursor: pointer;
    line-height: 1.2;
    touch-action: manipulation;
    transition: background-color 0.2s ease, color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
}

.menu-extra-toggle:hover,
.menu-extra.abierto .menu-extra-toggle {
    background: var(--color-btn);
    color: var(--white);
    border-color: var(--color-btn);
    box-shadow: 0 4px 12px rgba(20, 43, 74, 0.18);
}

.menu-extra-toggle:focus-visible {
    outline: 2px solid var(--color-btn);
    outline-offset: 2px;
}

.menu-extra-toggle .flecha {
    display: inline-block;
    font-size: 14px;
    line-height: 1;
    transition: transform 0.25s ease;
}

.menu-extra.abierto .menu-extra-toggle .flecha {
    transform: rotate(20deg) scale(1.1);
}

.menu-extra-opciones {
    position: absolute;
    top: calc(100% + 8px);
    right: 0;
    min-width: 195px;
    background: var(--white);
    border: 2px solid var(--color-primary);
    border-radius: 9px;
    box-shadow: 0 12px 28px rgba(20, 43, 74, 0.2);
    padding: 6px;
    display: flex;
    flex-direction: column;
    gap: 4px;
    z-index: 1200;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-6px);
    pointer-events: none;
    transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s ease;
}

.menu-extra.abierto .menu-extra-opciones {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
    pointer-events: auto;
}

.top-nav .menu-extra-opciones a {
    display: flex;
    align-items: center;
    gap: 8px;
    width: 100%;
    background: transparent;
    color: var(--ink-dark);
    text-decoration: none;
    padding: 10px 12px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: bold;
    transition: background-color 0.18s ease, color 0.18s ease, transform 0.18s ease;
}

.top-nav .menu-extra-opciones a:hover {
    background: var(--color-secondary);
    color: var(--color-primary);
    transform: translateX(3px);
}

.top-nav .menu-extra-opciones a:last-child {
    border-top: 1px solid #E5DEC9;
    margin-top: 3px;
    padding-top: 11px;
    color: #991B1B;
}

.top-nav .menu-extra-opciones a:last-child:hover {
    background: #FEE2E2;
    color: #B91C1C;
}

main {
    width: 100%;
    max-width: 1100px;
    margin: 40px auto;
    padding: 0 24px;
    flex: 1;
    min-width: 0;
}

.welcome-window {
    max-width: 680px;
    margin: 25px auto 45px;
    background: white;
    border: 1px solid #D9D2C4;
    border-radius: 12px;
    box-shadow: var(--shadow);
    overflow: hidden;
}

.window-bar {
    background: var(--color-primary);
    color: white;
    padding: 13px 19px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 12px;
    font-weight: bold;
    letter-spacing: 1px;
}

.window-controls {
    display: flex;
    gap: 7px;
}

.win-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    border: 1px solid white;
}

.d1 {
    background: var(--color-secondary);
}

.d2 {
    background: var(--color-btn);
}

.d3 {
    background: var(--color-btn-hover);
}

.welcome-body {
    padding: 38px;
}

.tag-brutal {
    display: inline-block;
    background: var(--color-secondary);
    color: var(--color-primary);
    padding: 7px 13px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: bold;
    margin-bottom: 18px;
}

.welcome-body h2 {
    color: var(--color-primary);
    font-size: 29px;
    line-height: 1.3;
    margin-bottom: 14px;
}

.welcome-body p {
    margin-bottom: 22px;
}

.brutal-input-group {
    margin-bottom: 20px;
}

.brutal-input-group label {
    display: block;
    font-weight: bold;
    margin-bottom: 9px;
    font-size: 13px;
}

.brutal-input {
    width: 100%;
    padding: 15px;
    background: white;
    border: 1px solid #B8C3CF;
    border-radius: 6px;
    font-size: 16px;
    color: var(--ink-dark);
}

.brutal-input:focus {
    outline: 2px solid var(--color-btn);
}

.brutal-btn {
    width: 100%;
    padding: 15px 18px;
    background: var(--color-btn);
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 15px;
    font-weight: bold;
    display: flex;
    justify-content: space-between;
}

.brutal-btn:hover {
    background: var(--color-btn-hover);
}

.welcome-chips {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-top: 25px;
}

.chip-box {
    background: var(--color-secondary);
    border: 1px solid #D9D2C4;
    border-radius: 6px;
    padding: 12px;
    text-align: center;
    font-size: 12px;
    font-weight: bold;
}

.hero-brutal {
    background: var(--color-primary);
    color: white;
    padding: 38px;
    border-radius: 10px;
    box-shadow: var(--shadow);
    margin-bottom: 35px;
}

.hero-brutal h2 {
    font-size: clamp(26px, 4vw, 40px);
    margin: 15px 0;
}

.hero-brutal .user-name {
    display: inline-block;
    background: var(--color-secondary);
    color: var(--color-primary);
    padding: 3px 10px;
    border-radius: 4px;
}

.hero-brutal p {
    max-width: 760px;
    color: var(--color-secondary);
    font-size: 16px;
}

.brutal-section {
    background: white;
    border: 1px solid #D9D2C4;
    border-radius: 10px;
    box-shadow: var(--shadow);
    margin-bottom: 28px;
    overflow: hidden;
}

.section-body {
    padding: 30px;
}

.section-title-row {
    display: flex;
    align-items: center;
    gap: 15px;
    border-bottom: 2px solid #D9D2C4;
    padding-bottom: 17px;
    margin-bottom: 22px;
    flex-wrap: wrap;
}

.num-block {
    background: var(--color-primary);
    color: white;
    padding: 9px 15px;
    border-radius: 5px;
    font-size: 21px;
    font-weight: bold;
}

.section-title-row h2 {
    margin: 0;
    color: var(--color-primary);
    font-size: clamp(21px, 3vw, 29px);
}

.section-body p {
    margin-bottom: 15px;
    font-size: 16px;
}

.providers-bar {
    background: var(--color-secondary);
    border: 1px solid #D9D2C4;
    border-radius: 7px;
    padding: 18px;
    margin-top: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

.provider-tags {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.provider-tag {
    background: var(--color-btn);
    color: white;
    padding: 7px 12px;
    border-radius: 4px;
    font-size: 13px;
    font-weight: bold;
}

.brutal-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 16px;
    list-style: none;
    margin: 0;
    padding-left: 0;
}

.brutal-card-item {
    background: var(--color-bg);
    border: 1px solid #D9D2C4;
    border-radius: 8px;
    padding: 22px;
    display: flex;
    flex-direction: column;
    gap: 13px;
    transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.28s ease, border-color 0.28s ease, background-color 0.28s ease;
}

.brutal-card-item:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 24px rgba(20, 43, 74, 0.12);
    border-color: var(--color-btn);
    background-color: #FFFFFF;
}

.card-icon-badge {
    display: inline-flex;
    width: fit-content;
    background: var(--color-primary);
    color: white;
    padding: 8px 12px;
    border-radius: 4px;
    font-weight: bold;
    font-size: 12px;
    transition: transform 0.25s ease, background-color 0.25s ease;
}

.brutal-card-item:hover .card-icon-badge {
    transform: scale(1.08);
    background-color: var(--color-btn);
}

.brutal-card-item span {
    font-weight: bold;
}

.steps-brutal {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 13px;
    list-style: none;
    margin: 20px 0;
    padding-left: 0;
    counter-reset: pasos;
}

.steps-brutal li {
    counter-increment: pasos;
    background: var(--color-bg);
    border: 1px solid #D9D2C4;
    border-radius: 7px;
    padding: 17px;
    cursor: pointer;
    font-weight: bold;
    display: flex;
    align-items: center;
    gap: 12px;
    user-select: none;
    position: relative;
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), background-color 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
}

.steps-brutal li:hover {
    transform: translateX(6px);
    background: #FAF6ED;
    border-color: var(--color-btn);
    box-shadow: 0 4px 12px rgba(20, 43, 74, 0.08);
}

.steps-brutal li::before {
    content: "0" counter(pasos);
    background: var(--color-primary);
    color: white;
    padding: 8px;
    border-radius: 4px;
    flex-shrink: 0;
}

.steps-brutal li.done {
    background: #E8F5E9;
    border-color: #2E7D32;
    color: #1B5E20;
    text-decoration: none;
}

.steps-brutal li.done::before {
    content: "✓";
    background: #2E7D32;
    color: white;
    font-weight: bold;
    transform: scale(1.08);
    transition: transform 0.2s ease;
}

.cta-brutal-row {
    display: flex;
    flex-wrap: wrap;
    gap: 13px;
    margin-top: 20px;
}

.btn-external {
    display: inline-block;
    background: var(--color-btn);
    color: white;
    text-decoration: none;
    padding: 13px 19px;
    border-radius: 6px;
    font-weight: bold;
}

.btn-external:hover {
    background: var(--color-btn-hover);
}

.security-list {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 14px;
    list-style: none;
    margin: 0;
    padding-left: 0;
}

.security-list li {
    background: var(--color-secondary);
    border: 1px solid #D9D2C4;
    border-radius: 7px;
    padding: 19px;
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.25s ease, border-color 0.25s ease;
}

.security-list li:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 20px rgba(20, 43, 74, 0.1);
    border-color: var(--color-btn);
}

.security-list li strong {
    display: block;
    color: var(--color-primary);
    margin-bottom: 8px;
}

.conclusion-bar {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 25px;
    padding-top: 20px;
    border-top: 2px solid #D9D2C4;
}

/* COMUNIDAD Y ESTADÍSTICAS */

.community-panel {
    background: var(--color-bg);
    border: 1px solid #D9D2C4;
    border-radius: 9px;
    padding: 25px;
    margin-top: 22px;
}

.community-panel h3 {
    color: var(--color-primary);
    font-size: 20px;
    margin: 0 0 12px;
}

.community-panel p {
    font-size: 15px;
}

.stats-overview {
    display: grid;
    grid-template-columns: minmax(270px, 1fr) minmax(0, 1.3fr);
    align-items: start;
    gap: 20px;
    margin-top: 17px;
}

.module-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
    gap: 11px;
}

.module-stat {
    background: white;
    border: 1px solid #D9D2C4;
    border-left: 4px solid var(--color-btn);
    border-radius: 6px;
    padding: 13px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    font-size: 14px;
}

.module-stat strong {
    background: var(--color-secondary);
    color: var(--color-primary);
    border-radius: 20px;
    padding: 4px 10px;
    white-space: nowrap;
}

.community-link {
    display: inline-block;
    background: var(--color-btn);
    color: white;
    padding: 12px 18px;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
    margin-top: 10px;
    transition: background-color 0.2s ease, transform 0.2s ease;
}

.community-link:hover {
    background: var(--color-btn-hover);
    transform: translateY(-2px);
}

footer {
    background: var(--color-primary);
    color: var(--color-secondary);
    padding: 40px 6% 120px;
    border-top: 5px solid var(--color-btn);
    margin-top: auto;
}

.footer-inner {
    max-width: 1100px;
    margin: auto;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 28px;
}

.footer-brand {
    font-size: 25px;
    font-weight: bold;
    margin: 0 0 6px;
}

.footer-sub {
    background: var(--color-secondary);
    color: var(--color-primary);
    padding: 16px 20px;
    border-radius: 10px;
    font-weight: bold;
    width: 100%;
    max-width: 440px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
}

/* ANIMACIONES */

@keyframes stampSpin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(22px); }
    to { opacity: 1; transform: translateY(0); }
}

.welcome-window,
.hero-brutal,
.brutal-section {
    animation: fadeInUp 0.55s cubic-bezier(0.16, 1, 0.3, 1) both;
}

.brutal-btn,
.btn-external,
.btn-submit-comment,
.btn-quick {
    transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.2s ease, background-color 0.2s ease;
    position: relative;
    overflow: hidden;
}

.brutal-btn:hover,
.btn-external:hover,
.btn-submit-comment:hover,
.btn-quick:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 18px rgba(20, 43, 74, 0.22);
}

.brutal-btn:active,
.btn-external:active,
.btn-submit-comment:active,
.btn-quick:active {
    transform: translateY(1px);
    box-shadow: 0 2px 8px rgba(20, 43, 74, 0.15);
}

/* CONTADOR DE VISITAS */

.visit-card-pro {
    background: linear-gradient(135deg, #142B4A 0%, #1F3F66 100%);
    color: white;
    border-radius: 12px;
    padding: 24px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-height: 165px;
    border: 2px solid #315B7D;
    box-shadow: 0 8px 24px rgba(20, 43, 74, 0.18);
    position: relative;
    overflow: hidden;
    transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease;
}

.visit-card-pro:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(20, 43, 74, 0.25);
}

.visit-header-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
    flex-wrap: wrap;
    gap: 8px;
}

.live-indicator {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.25);
    padding: 4px 11px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: #F5EEDC;
}

@keyframes livePulse {
    0%, 100% { transform: scale(1); opacity: 1; box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7); }
    50% { transform: scale(0.85); opacity: 0.6; box-shadow: 0 0 0 6px rgba(34, 197, 94, 0); }
}

.live-dot {
    width: 9px;
    height: 9px;
    background-color: #22C55E;
    border-radius: 50%;
    animation: livePulse 1.8s infinite ease-in-out;
    display: inline-block;
}

.visit-title-label {
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    color: #CBD5E1;
}

.stats-number-display {
    font-size: clamp(38px, 4vw, 50px);
    font-weight: 900;
    color: var(--color-secondary);
    line-height: 1.1;
    font-variant-numeric: tabular-nums;
    margin: 8px 0;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    display: flex;
    align-items: baseline;
    gap: 8px;
}

.stats-number-display .stats-unit {
    font-size: 14px;
    font-weight: 600;
    color: #CBD5E1;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.visit-card-desc {
    font-size: 13px;
    color: #E2E8F0;
    margin: 0;
    line-height: 1.4;
}

.welcome-visit-chip {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #FAF6ED;
    border: 1px solid #D9D2C4;
    padding: 8px 16px;
    border-radius: 30px;
    font-size: 13px;
    color: var(--color-primary);
    margin-bottom: 20px;
    font-weight: 600;
}

.welcome-btn-group {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: 15px;
}

.brutal-btn-alt {
    width: 100%;
    padding: 13px 18px;
    background: transparent;
    color: var(--color-btn);
    border: 2px solid var(--color-btn);
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    font-weight: bold;
    display: flex;
    justify-content: space-between;
    transition: all 0.2s ease;
}

.brutal-btn-alt:hover {
    background: var(--color-btn);
    color: white;
}

/* FORMULARIO DE COMENTARIOS */

.community-form {
    display: grid;
    gap: 14px;
    margin-top: 16px;
}

.form-group-relative {
    position: relative;
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.form-label-small {
    font-size: 12px;
    font-weight: 700;
    color: var(--color-primary);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.community-form input,
.community-form textarea {
    width: 100%;
    padding: 13px 15px;
    border: 2px solid #D0D8E0;
    border-radius: 8px;
    background: #FFFFFF;
    color: var(--ink-dark);
    font-family: inherit;
    font-size: 16px;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.community-form input:focus,
.community-form textarea:focus {
    outline: none;
    border-color: var(--color-btn);
    box-shadow: 0 0 0 3px rgba(49, 91, 125, 0.2);
}

.char-counter-text {
    font-size: 12px;
    color: #64748B;
    text-align: right;
    margin-top: -8px;
    font-variant-numeric: tabular-nums;
}

.btn-submit-comment {
    justify-self: start;
    background: var(--color-btn);
    color: white;
    border: none;
    border-radius: 8px;
    padding: 14px 24px;
    font-weight: 700;
    font-size: 15px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 9px;
}

.btn-submit-comment:disabled {
    opacity: 0.65;
    cursor: not-allowed;
}

.alert-feedback {
    display: none;
    padding: 12px 16px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    margin-top: 12px;
    animation: fadeInUp 0.3s ease;
}

.alert-feedback.alert-success {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #E8F5E9;
    border: 1px solid #A5D6A7;
    color: #1B5E20;
}

.alert-feedback.alert-error {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #FFEBEE;
    border: 1px solid #FFCDD2;
    color: #B71C1C;
}

/* APARTADO DE OPINIONES Y COMENTARIOS */

.opinions-section-box {
    margin-top: 15px;
}

.opinions-top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 14px;
    border-bottom: 2px solid #E2D9C8;
    padding-bottom: 16px;
    margin-bottom: 20px;
}

.opinions-top-title {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.opinions-top-title h3 {
    margin: 0;
    font-size: 21px;
    color: var(--color-primary);
}

.opinions-counter-pill {
    background: var(--color-primary);
    color: var(--color-secondary);
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 0.5px;
}

.opinions-tabs {
    display: flex;
    gap: 8px;
}

.opinion-tab-btn {
    background: #FFFFFF;
    border: 1px solid #D0D8E0;
    color: var(--ink-dark);
    padding: 7px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
}

.opinion-tab-btn:hover,
.opinion-tab-btn.tab-active {
    background: var(--color-btn);
    color: white;
    border-color: var(--color-btn);
}

@keyframes commentSlideIn {
    from { opacity: 0; transform: translateY(-14px) scale(0.98); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

.opinion-item {
    background: #FFFFFF;
    border: 1px solid #D9D2C4;
    border-left: 5px solid var(--color-btn);
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 16px;
    box-shadow: 0 3px 12px rgba(20, 43, 74, 0.05);
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.25s ease, border-left-color 0.25s ease;
    animation: commentSlideIn 0.4s cubic-bezier(0.16, 1, 0.3, 1) both;
}

.opinion-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 22px rgba(20, 43, 74, 0.1);
    border-left-color: var(--color-primary);
}

.opinion-card-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 12px;
}

.opinion-author-wrap {
    display: flex;
    align-items: center;
    gap: 12px;
}

.opinion-avatar {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 15px;
    letter-spacing: 0.5px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    flex-shrink: 0;
}

.opinion-meta {
    display: flex;
    flex-direction: column;
}

.opinion-name-row {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.opinion-name {
    font-size: 16px;
    font-weight: 800;
    color: var(--color-primary);
}

.community-member-badge {
    background: #E0F2FE;
    color: #0369A1;
    font-size: 10px;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 10px;
    text-transform: uppercase;
}

.opinion-date {
    font-size: 12px;
    color: #64748B;
    margin-top: 2px;
}

.opinion-content-text {
    font-size: 15px;
    line-height: 1.65;
    color: #24384D;
    margin: 0 0 14px;
    white-space: pre-line;
    word-break: break-word;
    overflow-wrap: anywhere;
}

.opinion-card-bottom {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    border-top: 1px solid #F1ECE1;
    padding-top: 10px;
}

@keyframes heartPop {
    0% { transform: scale(1); }
    50% { transform: scale(1.35); }
    100% { transform: scale(1); }
}

.btn-like-opinion {
    background: transparent;
    border: 1px solid #D9D2C4;
    border-radius: 20px;
    padding: 6px 14px;
    font-size: 13px;
    font-weight: 600;
    color: #475569;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s ease;
}

.btn-like-opinion:hover {
    background: #FEE2E2;
    border-color: #FCA5A5;
    color: #DC2626;
    transform: scale(1.05);
}

.btn-like-opinion.liked {
    background: #FEF2F2;
    border-color: #EF4444;
    color: #DC2626;
    font-weight: 700;
}

.btn-like-opinion.liked .like-icon {
    animation: heartPop 0.35s ease;
}

.empty-opinions-state {
    text-align: center;
    padding: 42px 20px;
    background: #FFFFFF;
    border: 2px dashed #D9D2C4;
    border-radius: 12px;
    color: #64748B;
}

.empty-opinions-state .empty-icon {
    font-size: 44px;
    display: block;
    margin-bottom: 12px;
}

.btn-cambiar-nombre {
    background: rgba(255, 255, 255, 0.15);
    color: white;
    text-decoration: none;
    border: 1px solid rgba(255, 255, 255, 0.3);
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.2s ease;
}

.btn-cambiar-nombre:hover {
    background: var(--color-secondary);
    color: var(--color-primary);
}

/* ADAPTACIÓN TÉCNICA PARA TABLET Y CELULAR */

@media (max-width: 800px) {
    .header-container {
        flex-direction: column;
        align-items: flex-start;
    }

    .kinetic-stamp {
        display: none;
    }

    .stats-overview {
        grid-template-columns: 1fr;
    }

    .welcome-chips {
        grid-template-columns: 1fr;
    }

    .section-body,
    .welcome-body,
    .hero-brutal {
        padding: 22px;
    }

    .community-panel {
        padding: 18px;
    }

    .btn-submit-comment {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 768px) {
    .top-nav {
        position: static;
    }
}

@media (max-width: 600px) {
    .logo-esquina {
        top: 8px;
        left: 10px;
        width: 44px;
        height: 44px;
    }

    .marquee-wrap {
        max-width: 100%;
        padding: 10px 12px 10px 64px;
    }

    main {
        width: 100%;
        padding: 0 14px;
        margin: 22px auto;
    }

    header {
        padding: 28px 16px 28px 64px;
    }

    header h1 {
        font-size: clamp(26px, 7.5vw, 36px);
        overflow-wrap: anywhere;
    }

    .subtitle {
        max-width: 100%;
        white-space: normal;
    }

    .nav-container {
        padding: 12px 14px;
        align-items: stretch;
    }

    .nav-links {
        width: 100%;
        display: grid;
        grid-template-columns: 1fr;
        gap: 8px;
    }

    .top-nav .nav-links a {
        width: 100%;
        justify-content: center;
        text-align: center;
        white-space: normal;
    }

    .nav-actions {
        width: 100%;
        display: flex;
        align-items: stretch;
        gap: 8px;
    }

    .nav-status {
        flex: 1;
        min-width: 0;
        text-align: center;
        overflow-wrap: anywhere;
        white-space: normal;
    }

    .menu-extra-toggle {
        height: 100%;
        white-space: nowrap;
    }

    .menu-extra-opciones {
        right: 0;
        min-width: 190px;
    }

    .welcome-window {
        margin: 15px auto 25px;
    }

    .welcome-body {
        padding: 20px 16px;
    }

    .welcome-body h2 {
        font-size: 23px;
    }

    .welcome-visit-chip {
        max-width: 100%;
        flex-wrap: wrap;
        font-size: 12px;
    }

    .welcome-chips {
        grid-template-columns: 1fr;
    }

    .hero-brutal {
        padding: 22px 17px;
    }

    .hero-brutal h2 {
        font-size: 25px;
        overflow-wrap: anywhere;
    }

    .hero-brutal .user-name {
        overflow-wrap: anywhere;
        max-width: 100%;
    }

    .section-body {
        padding: 18px 14px;
    }

    .window-bar {
        padding: 11px 12px;
        font-size: 10px;
        letter-spacing: 0.5px;
        gap: 8px;
    }

    .window-controls {
        flex-shrink: 0;
    }

    .section-title-row {
        gap: 10px;
    }

    .section-title-row h2 {
        font-size: 21px;
        overflow-wrap: anywhere;
    }

    .providers-bar {
        padding: 13px;
    }

    .provider-tags {
        width: 100%;
    }

    .brutal-grid,
    .steps-brutal,
    .security-list {
        grid-template-columns: minmax(0, 1fr);
        padding-left: 0;
    }

    .brutal-card-item,
    .steps-brutal li,
    .security-list li {
        min-width: 0;
    }

    .steps-brutal li {
        align-items: flex-start;
        font-size: 14px;
    }

    .cta-brutal-row {
        flex-direction: column;
    }

    .btn-external {
        width: 100%;
        text-align: center;
    }

    .conclusion-bar {
        flex-direction: column;
    }

    .community-panel {
        padding: 15px 12px;
    }

    .stats-overview {
        grid-template-columns: minmax(0, 1fr);
    }

    .visit-card-pro {
        padding: 18px;
        min-width: 0;
    }

    .stats-number-display {
        flex-wrap: wrap;
        font-size: 38px;
    }

    .module-stats {
        grid-template-columns: minmax(0, 1fr);
    }

    .module-stat {
        min-width: 0;
    }

    .opinions-top-bar {
        align-items: flex-start;
    }

    .opinions-top-title {
        width: 100%;
    }

    .opinions-top-title h3 {
        font-size: 18px;
    }

    .opinions-tabs {
        width: 100%;
    }

    .opinion-tab-btn {
        flex: 1;
        padding: 9px 8px;
    }

    .opinion-item {
        padding: 14px;
    }

    .opinion-card-top {
        flex-wrap: wrap;
    }

    .opinion-author-wrap {
        min-width: 0;
    }

    .opinion-name-row {
        min-width: 0;
    }

    .opinion-name {
        overflow-wrap: anywhere;
    }

    .community-form input,
    .community-form textarea {
        font-size: 16px;
    }

    .footer-inner {
        flex-direction: column;
    }

    .footer-sub {
        width: 100%;
        max-width: 100%;
    }

    footer {
        padding: 28px 18px 104px;
    }
}

@media (hover: none) {
    .brutal-card-item:hover,
    .security-list li:hover,
    .opinion-item:hover,
    .visit-card-pro:hover {
        transform: none;
    }
}

</style>

<link rel="stylesheet" href="../../botones.css">
<link rel="stylesheet" href="../../busqueda.css">
<link rel="stylesheet" href="../../controles-musica.css">

</head>

<body id="inicio-pagina">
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



<div id="scroll-progress"></div>

<a href="index.php" class="logo-esquina" aria-label="Inicio - Navojoa Conecta 2.0">
    <img src="logo.jpeg" alt="Logo Navojoa Conecta 2.0">
</a>


<div class="marquee-wrap">
    <div class="marquee-track">
        <span>GUÍA DIGITAL INTERACTIVA</span>
        <span>/// CORREO ELECTRÓNICO</span>
        <span>/// NAVOJOA CONECTA 2.0</span>
        <span>/// COMUNICACIÓN DIGITAL</span>
        <span>GUÍA DIGITAL INTERACTIVA</span>
        <span>/// CORREO ELECTRÓNICO</span>
        <span>/// NAVOJOA CONECTA 2.0</span>
        <span>/// COMUNICACIÓN DIGITAL</span>
    </div>
</div>

<header>
    <div class="header-container">
        <div>
            <div class="brutal-badge">● NAVOJOA CONECTA 2.0</div>
            <h1>CORREO <span class="stroke-word">ELECTRÓNICO</span></h1>
            <p class="subtitle">Centro de información</p>
        </div>

        <div class="kinetic-stamp">
            <div class="stamp-core">✉</div>
        </div>
    </div>
</header>

<nav class="top-nav" aria-label="Accesos rápidos">
    <div class="nav-container">
        <div class="nav-links">
            <a href="https://support.google.com/mail/" target="_blank" rel="noopener noreferrer">
                 Centro de ayuda ↗
            </a>

            <a href="https://outlook.live.com/" target="_blank" rel="noopener noreferrer">
                Servicio de correo Outlook ↗
            </a>
        </div>

        <div class="nav-actions">
            <div class="nav-status" id="sys-clock">SYS_ONLINE</div>

        </div>
    </div>
</nav>

<main>

<?php if ($nombre === "") { ?>

    <section id="welcome-view" class="welcome-window">
        <div class="window-bar">
            <span>TERMINAL_BIENVENIDA.EXE</span>
            <div class="window-controls">
                <span class="win-dot d1"></span>
                <span class="win-dot d2"></span>
                <span class="win-dot d3"></span>
            </div>
        </div>

        <div class="welcome-body">

            <span class="tag-brutal">BIENVENIDO // NAVOJOA CONECTA 2.0</span>

            <h2>Antes de comenzar, ¿cómo te llamas?</h2>

            <p>Escribe tu nombre para ingresar a la guía y registrar tu visita en tiempo real.</p>

            <?php if ($errorBienvenida !== '') { ?>
                <div class="alert-feedback alert-error" role="alert" style="display:flex;margin-bottom:16px;">
                    <span>⚠</span>
                    <div><?php echo htmlspecialchars($errorBienvenida, ENT_QUOTES, 'UTF-8'); ?></div>
                </div>
            <?php } ?>

            <form method="POST" action="<?php echo htmlspecialchars($urlBase, ENT_QUOTES, 'UTF-8'); ?>" id="form-bienvenida">
                <div class="brutal-input-group">
                    <label for="nombre-input">INGRESA TU NOMBRE PARA ENTRAR:</label>
                    <input type="text" id="nombre-input" name="nombre" class="brutal-input" placeholder="Ej. Juan Pérez" maxlength="60" required autofocus>
                </div>

                <div class="welcome-btn-group">
                    <button type="submit" class="brutal-btn">
                        <span>Ingresar a la guía</span>
                        <span>ENTRAR →</span>
                    </button>
                </div>
            </form>

            <?php if (!empty($personasIngresadas)) { ?>
                <div style="margin-top:20px;padding:12px 16px;background:#FAF6ED;border:1px solid #D9D2C4;border-radius:8px;font-size:13px;">
                    <strong style="color:var(--color-primary);">👥 Personas que han ingresado recientemente:</strong>
                    <div style="margin-top:8px;display:flex;gap:8px;flex-wrap:wrap;">
                        <?php
                        $mostrar = array_slice($personasIngresadas, 0, 6);

                        foreach ($mostrar as $p) {
                            echo '<span style="background:white;padding:3px 10px;border-radius:15px;border:1px solid #D0D8E0;font-weight:600;color:var(--color-primary);font-size:12px;">👤 ' . htmlspecialchars($p['nombre'], ENT_QUOTES, 'UTF-8') . '</span>';
                        }
                        ?>
                    </div>
                </div>
            <?php } ?>

            <div class="welcome-chips">
                <div class="chip-box">01 // CONCEPTOS</div>
                <div class="chip-box">02 // FUNCIONES</div>
                <div class="chip-box">03 // SEGURIDAD</div>
            </div>
        </div>
    </section>

<?php } else { ?>

    <div id="guide-view">

        <section class="hero-brutal">
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:12px;">
                <span class="tag-brutal" style="margin-bottom:0;">INFORMACIÓN PERSONALIZADA</span>
                <a href="?cambiar_nombre=1" class="btn-cambiar-nombre">✎ Cambiar nombre</a>
            </div>

            <h2>Bienvenido, <span class="user-name"><?php echo htmlspecialchars($nombre, ENT_QUOTES, "UTF-8"); ?></span></h2>

            <p>
                En esta guía conocerás los aspectos fundamentales del correo
                electrónico, sus principales funciones y las recomendaciones
                para utilizarlo de manera responsable.
            </p>
        </section>

        <section class="brutal-section">
            <div class="window-bar">
                <span>MODULO_01 // DEFINICIÓN DEL CORREO ELECTRONICO</span>
                <div class="window-controls">
                    <span class="win-dot d1"></span>
                    <span class="win-dot d2"></span>
                    <span class="win-dot d3"></span>
                </div>
            </div>

            <div class="section-body">
                <div class="section-title-row">
                    <div class="num-block">01</div>
                    <h2>¿Qué es el correo electrónico?</h2>
                </div>

                <p>
                    El correo electrónico es un medio de comunicación digital
                    que permite enviar y recibir mensajes mediante internet.
                    Se utiliza para compartir información en ámbitos académicos,
                    personales y laborales.
                </p>

                <p>
                    Cada cuenta tiene una dirección electrónica que identifica
                    al destinatario. Algunos servicios conocidos son Gmail,
                    Outlook y Yahoo Mail.
                </p>

                <div class="providers-bar">
                    <strong>PROVEEDORES DESTACADOS EN RED:</strong>

                    <div class="provider-tags">
                        <span class="provider-tag">GMAIL</span>
                        <span class="provider-tag">OUTLOOK</span>
                        <span class="provider-tag">YAHOO MAIL</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="brutal-section">
            <div class="window-bar">
                <span>MODULO_02 // FUNCIONES</span>
                <div class="window-controls">
                    <span class="win-dot d1"></span>
                    <span class="win-dot d2"></span>
                    <span class="win-dot d3"></span>
                </div>
            </div>

            <div class="section-body">
                <div class="section-title-row">
                    <div class="num-block">02</div>
                    <h2>Funciones principales</h2>
                </div>

                <ul class="brutal-grid">
                    <li class="brutal-card-item">
                        <div class="card-icon-badge"></div>
                        <span>Enviar y recibir mensajes electrónicos.</span>
                    </li>

                    <li class="brutal-card-item">
                        <div class="card-icon-badge"></div>
                        <span>Adjuntar documentos, imágenes y otros archivos.</span>
                    </li>

                    <li class="brutal-card-item">
                        <div class="card-icon-badge"></div>
                        <span>Organizar mensajes en carpetas o categorías.</span>
                    </li>

                    <li class="brutal-card-item">
                        <div class="card-icon-badge"></div>
                        <span>Buscar mensajes anteriores.</span>
                    </li>

                    <li class="brutal-card-item">
                        <div class="card-icon-badge"></div>
                        <span>Comunicarse desde diferentes dispositivos.</span>
                    </li>
                </ul>
            </div>
        </section>

        <section class="brutal-section">
            <div class="window-bar">
                <span>MODULO_03 // PROTOCOLO DE REGISTRO</span>
                <div class="window-controls">
                    <span class="win-dot d1"></span>
                    <span class="win-dot d2"></span>
                    <span class="win-dot d3"></span>
                </div>
            </div>

            <div class="section-body">
                <div class="section-title-row">
                    <div class="num-block">03</div>
                    <h2>Pasos para crear una cuenta</h2>
                </div>

                <ol class="steps-brutal">
                    <li data-paso="0" tabindex="0" role="checkbox" aria-checked="false">Elegir un proveedor de correo electrónico.</li>
                    <li data-paso="1" tabindex="0" role="checkbox" aria-checked="false">Entrar al sitio oficial del proveedor.</li>
                    <li data-paso="2" tabindex="0" role="checkbox" aria-checked="false">Buscar la opción para crear una cuenta.</li>
                    <li data-paso="3" tabindex="0" role="checkbox" aria-checked="false">Completar los datos solicitados.</li>
                    <li data-paso="4" tabindex="0" role="checkbox" aria-checked="false">Elegir una dirección de correo disponible.</li>
                    <li data-paso="5" tabindex="0" role="checkbox" aria-checked="false">Seguir las instrucciones para finalizar el registro.</li>
                </ol>

                <div class="cta-brutal-row">
                    <a href="https://accounts.google.com/signup" target="_blank" rel="noopener noreferrer" class="btn-external">
                        Crear cuenta de Google ↗
                    </a>

                    <a href="https://signup.live.com/" target="_blank" rel="noopener noreferrer" class="btn-external">
                        Crear cuenta de Outlook ↗
                    </a>
                </div>
            </div>
        </section>

        <section class="brutal-section">
            <div class="window-bar">
                <span>MODULO_04 // USO RESPONSABLE</span>
                <div class="window-controls">
                    <span class="win-dot d1"></span>
                    <span class="win-dot d2"></span>
                    <span class="win-dot d3"></span>
                </div>
            </div>

            <div class="section-body">
                <div class="section-title-row">
                    <div class="num-block">04</div>
                    <h2>Recomendaciones para un uso responsable</h2>
                </div>

                <p>Para utilizar el correo electrónico de forma segura, es importante seguir estas recomendaciones:</p>

                <ol class="security-list">
                    <li>
                        <strong>01 // Proteger la contraseña</strong>
                        <div>Utiliza una contraseña segura y no la compartas.</div>
                    </li>

                    <li>
                        <strong>02 // Verificar los remitentes</strong>
                        <div>Revisa quién envía cada mensaje antes de responder.</div>
                    </li>

                    <li>
                        <strong>03 // Evitar enlaces sospechosos</strong>
                        <div>No abras enlaces ni archivos inesperados.</div>
                    </li>

                    <li>
                        <strong>04 // Activar medidas adicionales</strong>
                        <div>Utiliza la verificación en dos pasos cuando esté disponible.</div>
                    </li>

                    <li>
                        <strong>05 // Cuidar la información personal</strong>
                        <div>Evita compartir datos privados con desconocidos.</div>
                    </li>

                    <li>
                        <strong>06 // Cerrar la sesión</strong>
                        <div>Sal de tu cuenta al utilizar equipos compartidos.</div>
                    </li>
                </ol>
            </div>
        </section>

        <section class="brutal-section">
            <div class="window-bar">
                <span>MODULO_05 // SÍNTESIS </span>
                <div class="window-controls">
                    <span class="win-dot d1"></span>
                    <span class="win-dot d2"></span>
                    <span class="win-dot d3"></span>
                </div>
            </div>

            <div class="section-body">
                <div class="section-title-row">
                    <div class="num-block">05</div>
                    <h2>Conclusión</h2>
                </div>

                <p>
                    <strong><?php echo htmlspecialchars($nombre, ENT_QUOTES, "UTF-8"); ?></strong>, el correo electrónico
                    es una herramienta esencial para la comunicación actual.
                    Permite intercambiar información, compartir archivos y
                    realizar actividades escolares o laborales. Conocer sus
                    funciones y aplicar medidas de protección ayuda a utilizarlo
                    de manera eficiente y responsable.
                </p>

                <p>Para obtener más información, consulta el centro de ayuda de tu proveedor.</p>

                <div class="conclusion-bar">
                    <a href="https://support.google.com/mail/" target="_blank" rel="noopener noreferrer" class="btn-external">
                        Consultar centro de ayuda ↗
                    </a>

                    <a href="#inicio-pagina" class="btn-external">
                        ↑ Volver al inicio
                    </a>
                </div>
            </div>
        </section>

        

    </div>

<?php } ?>

</main>

<div class="marquee-wrap" style="padding-left: 16px;">
    <div class="marquee-track">
        <span>★ NAVOJOA CONECTA 2.0</span>
        <span>★ CORREO ELECTRONICO</span>
        <span>★ NAVOJOA CONECTA 2.0</span>
        <span>★ CORREO ELECTRONICO</span>
        <span>★ NAVOJOA CONECTA 2.0</span>
        <span>★ CORREO ELECTRONICO</span>
        <span>★ NAVOJOA CONECTA 2.0</span>
        <span>★ CORREO ELECTRONICO</span>
    </div>
</div>

<footer>
    <div class="footer-inner">
        <div>
            <p class="footer-brand">Navojoa Conecta 2.0</p>
            <p style="margin:0;"></p>
            <p style="margin-top:14px;margin-bottom:6px;font-weight:bold;">Nombre de los integrantes:</p>

            <ul style="padding-left:20px;margin:0;">
                <li>Cruz Rodriguez Sofia Paola</li>
                <li>Gonzalez Alvarez Michelle</li>
                <li>Salas Grijalva Abril</li>
                <li>Sanchez Quezada Lorenzo Rodrigo</li>
                <li>Torres Lopez Miguel Alejandro</li>
            </ul>
        </div>

        <div class="footer-sub">
            Video Explicativo

            <img src="qrvideo.jpeg" alt="Código QR para ver el nuevo video explicativo"
                style="width:220px; max-width:100%; height:auto; border-radius:13px; display:block; margin:20px auto 0; object-fit:contain;">
            <p style="margin-top:12px; text-align:center;">Escanea el código QR para ver el nuevo video explicativo.</p>
        </div>
    </div>
</footer>


<script src="../../botones.js"></script>
<script src="../../musica.js"></script>
<script>
(function () {
    const menuExtra = document.getElementById("menuExtra");
    const menuToggle = document.getElementById("menuExtraToggle");

    if (!menuExtra || !menuToggle) return;

    function cerrarMenuExtra() {
        menuExtra.classList.remove("abierto");
        menuToggle.setAttribute("aria-expanded", "false");
    }

    menuToggle.addEventListener("click", function (evento) {
        evento.stopPropagation();
        const abierto = menuExtra.classList.toggle("abierto");
        menuToggle.setAttribute("aria-expanded", abierto ? "true" : "false");
    });

    document.addEventListener("click", function (evento) {
        if (!menuExtra.contains(evento.target)) {
            cerrarMenuExtra();
        }
    });

    document.addEventListener("keydown", function (evento) {
        if (evento.key === "Escape") {
            cerrarMenuExtra();
        }
    });
})();
</script>

<script>
(function () {
    const barra = document.getElementById("scroll-progress");

    function actualizarBarraProgreso() {
        if (!barra) return;

        const desplazamiento = window.scrollY || window.pageYOffset || 0;
        const total = document.documentElement.scrollHeight - window.innerHeight;
        const porcentaje = total > 0
            ? Math.min(100, Math.max(0, (desplazamiento / total) * 100))
            : 0;

        barra.style.width = porcentaje + "%";
    }

    if (barra) {
        window.addEventListener("scroll", actualizarBarraProgreso, { passive: true });
        window.addEventListener("resize", actualizarBarraProgreso, { passive: true });
        actualizarBarraProgreso();
    }

    const reloj = document.getElementById("sys-clock");

    if (reloj) {
        const inicioPagina = Date.now();

        function actualizarReloj() {
            const segundosTotales = Math.max(0, Math.floor((Date.now() - inicioPagina) / 1000));
            const horas = String(Math.floor(segundosTotales / 3600)).padStart(2, "0");
            const minutos = String(Math.floor((segundosTotales % 3600) / 60)).padStart(2, "0");
            const segundos = String(segundosTotales % 60).padStart(2, "0");

            reloj.textContent = "Tiempo en la página // " + horas + ":" + minutos + ":" + segundos;
        }

        actualizarReloj();
        setInterval(actualizarReloj, 1000);
    }

    const pasos = document.querySelectorAll(".steps-brutal li[data-paso]");

    if (pasos.length > 0) {
        const clavePasos = "nc2_pasos_completados";

        function cargarPasos() {
            try {
                const guardados = JSON.parse(localStorage.getItem(clavePasos) || "[]");
                return Array.isArray(guardados) ? guardados.map(String) : [];
            } catch (e) {
                return [];
            }
        }

        function guardarPasos(lista) {
            try {
                localStorage.setItem(clavePasos, JSON.stringify(lista));
            } catch (e) {
                // Ignorar si el navegador bloquea localStorage
            }
        }

        const completados = new Set(cargarPasos());

        function aplicarEstadoPaso(elemento, marcado) {
            elemento.classList.toggle("done", marcado);
            elemento.setAttribute("aria-checked", marcado ? "true" : "false");
        }

        function alternarPaso(elemento) {
            const idPaso = String(elemento.dataset.paso || "");
            const nuevoEstado = !completados.has(idPaso);

            if (nuevoEstado) {
                completados.add(idPaso);
            } else {
                completados.delete(idPaso);
            }

            aplicarEstadoPaso(elemento, nuevoEstado);
            guardarPasos(Array.from(completados));
        }

        pasos.forEach(function (paso) {
            const idPaso = String(paso.dataset.paso || "");
            aplicarEstadoPaso(paso, completados.has(idPaso));

            paso.addEventListener("click", function () {
                alternarPaso(paso);
            });

            paso.addEventListener("keydown", function (evento) {
                if (evento.key === "Enter" || evento.key === " ") {
                    evento.preventDefault();
                    alternarPaso(paso);
                }
            });
        });
    }
})();
</script>






</body>
</html>
