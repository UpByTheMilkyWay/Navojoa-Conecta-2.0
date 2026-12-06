<?php
declare(strict_types=1);

session_start();

function h(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

// El juego reutiliza el correo de la sesión de login si existe.
function correoDeSesion(): string
{
    $posibles = [
        $_SESSION['correo'] ?? null,
        $_SESSION['email'] ?? null,
        $_SESSION['usuario']['correo'] ?? null,
        $_SESSION['usuario']['email'] ?? null,
        $_SESSION['user']['email'] ?? null,
    ];
    foreach ($posibles as $correo) {
        if (is_string($correo) && filter_var(trim($correo), FILTER_VALIDATE_EMAIL)) {
            return strtolower(trim($correo));
        }
    }
    return '';
}

function correoVisible(string $correo): string
{
    $partes = explode('@', $correo, 2);
    if (count($partes) !== 2) return 'Jugador';
    $usuario = $partes[0];
    $visible = mb_substr($usuario, 0, 2, 'UTF-8');
    return $visible . str_repeat('*', max(2, mb_strlen($usuario, 'UTF-8') - 2)) . '@' . $partes[1];
}

function guardarMejorPuntaje(string $correo, int $puntos): void
{
    $archivo = __DIR__ . '/data/puntuaciones.json';
    $registros = is_file($archivo) ? json_decode((string) file_get_contents($archivo), true) : [];
    if (!is_array($registros)) $registros = [];
    $correo = strtolower(trim($correo));
    if (!isset($registros[$correo]) || $puntos > (int) ($registros[$correo]['puntos'] ?? 0)) {
        $registros[$correo] = [
            'correo' => $correo,
            'puntos' => $puntos,
            'actualizado' => date('c'),
        ];
        file_put_contents($archivo, json_encode($registros, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
    }
}

// 1. Cargar niveles y casos desde data/casos.json
$archivoCasos = __DIR__ . '/data/casos.json';
$datosJson = is_file($archivoCasos) ? json_decode((string) file_get_contents($archivoCasos), true) : [];
$niveles = is_array($datosJson['niveles'] ?? null) ? $datosJson['niveles'] : [];

$nivelesPorId = [];
$totalCasos = 0;
$totalEleccion = 0;
$totalInspector = 0;

foreach ($niveles as $nivel) {
    $id = (int) ($nivel['id'] ?? 0);
    $nivelesPorId[$id] = $nivel;
    foreach (($nivel['casos'] ?? []) as $caso) {
        $totalCasos++;
        if (($caso['tipo'] ?? 'eleccion') === 'inspector') {
            $totalInspector++;
        } else {
            $totalEleccion++;
        }
    }
}

// 2. Catálogo básico de los 5 documentos
$documentos = [
    'acta' => [
        'nombre' => 'Acta de nacimiento',
        'resumen' => 'Nombre completo, edad y padres',
        'que_es' => 'Documento del Registro Civil que certifica el nacimiento de una persona.',
        'para_que' => 'Acreditar nombre completo, edad, fecha de nacimiento y parentesco.',
        'que_revisar' => 'Que el nombre coincida con el titular y las fechas sean correctas.',
    ],
    'curp' => [
        'nombre' => 'CURP',
        'resumen' => 'Clave única de 18 caracteres',
        'que_es' => 'Clave alfanumérica de 18 caracteres asignada a ciudadanos en México.',
        'para_que' => 'Trámites federales, becas, escuelas y expedientes oficiales.',
        'que_revisar' => 'Debe tener exactamente 18 caracteres y coincidir con la fecha de nacimiento (AAMMDD).',
    ],
    'nss' => [
        'nombre' => 'NSS (IMSS)',
        'resumen' => 'Número de seguridad social (11 dígitos)',
        'que_es' => 'Número permanente de 11 dígitos asignado por el IMSS.',
        'para_que' => 'Empleo formal, atención médica del IMSS e Infonavit.',
        'que_revisar' => 'Debe tener solo 11 números, sin letras ni espacios.',
    ],
    'cfe' => [
        'nombre' => 'Recibo de CFE',
        'resumen' => 'Comprobante de domicilio',
        'que_es' => 'Recibo de luz emitido por la Comisión Federal de Electricidad.',
        'para_que' => 'Comprobar la dirección donde vive el solicitante.',
        'que_revisar' => 'Debe tener máximo 3 meses de antigüedad y no sirve como identificación oficial.',
    ],
    'correo' => [
        'nombre' => 'Correo electrónico',
        'resumen' => 'Contacto y avisos digitales',
        'que_es' => 'Dirección personal para recibir mensajes y notificaciones en línea.',
        'para_que' => 'Crear cuentas, recibir avisos y recuperar contraseñas.',
        'que_revisar' => 'Debe tener un símbolo @, un dominio válido y ningún espacio.',
    ],
];

$etiquetas = [
    'titular' => 'Titular',
    'folio' => 'Folio / NSS',
    'clave' => 'Clave CURP',
    'emision' => 'Estatus',
    'fecha_emision' => 'Fecha de emisión',
    'fecha_nacimiento' => 'Fecha de nacimiento',
    'domicilio' => 'Domicilio',
    'direccion' => 'Correo',
    'uso' => 'Uso',
];

// 3. Iniciar un nivel por GET (?nivel=1)
if (isset($_GET['nivel'])) {
    $nivelId = (int) $_GET['nivel'];
    if (isset($nivelesPorId[$nivelId])) {
        $puntosPrevios = 0;
        if ($nivelId === 1) {
            unset($_SESSION['puntaje_guardado'], $_SESSION['error_correo'], $_SESSION['correo_juego']);
        }
        if ($nivelId > 1 && isset($_SESSION['juego']) && !empty($_SESSION['juego']['terminado'])
            && (int) ($_SESSION['juego']['nivel'] ?? 0) === $nivelId - 1) {
            $puntosPrevios = (int) ($_SESSION['juego']['puntos'] ?? 0);
        }
        $_SESSION['juego'] = [
            'nivel' => $nivelId,
            'indice' => 0,
            'aciertos' => 0,
            'puntos' => $puntosPrevios,
            'resultado' => null,
            'terminado' => false,
        ];
        header('Location: index.php?vista=jugar');
        exit;
    }
    header('Location: index.php');
    exit;
}

// Guardar puntaje final con el correo del login o el correo proporcionado (sin contraseña).
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'guardar_puntaje' && isset($_SESSION['juego'])) {
    $correo = correoDeSesion();
    if ($correo === '') {
        $correoIngresado = trim((string) ($_POST['correo'] ?? ''));
        if (filter_var($correoIngresado, FILTER_VALIDATE_EMAIL)) {
            $correo = strtolower($correoIngresado);
            $_SESSION['correo_juego'] = $correo;
        }
    }
    if ($correo !== '') {
        guardarMejorPuntaje($correo, (int) ($_SESSION['juego']['puntos'] ?? 0));
        $_SESSION['puntaje_guardado'] = true;
    } else {
        $_SESSION['error_correo'] = 'Escribe un correo electrónico válido para guardar tu puntaje.';
    }
    header('Location: index.php?vista=jugar');
    exit;
}

// 4. Procesar respuestas y avance por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['juego'])) {
    $juego = &$_SESSION['juego'];
    $nivelActual = $nivelesPorId[$juego['nivel']] ?? null;
    $accion = (string) ($_POST['accion'] ?? '');

    if ($nivelActual !== null && $accion === 'responder' && $juego['resultado'] === null && !$juego['terminado']) {
        $caso = $nivelActual['casos'][$juego['indice']] ?? null;
        if ($caso !== null) {
            $respuesta = trim((string) ($_POST['respuesta'] ?? ''));
            $tipo = (string) ($caso['tipo'] ?? 'eleccion');

            if ($tipo === 'inspector') {
                $esperada = !empty($caso['es_valido']) ? 'aprobar' : 'rechazar';
                $correctaTexto = $esperada === 'aprobar' ? 'Aprobar' : 'Rechazar';
            } else {
                $esperada = (string) ($caso['respuesta_correcta'] ?? '');
                $correctaTexto = $documentos[$esperada]['nombre'] ?? $esperada;
            }

            $ok = ($respuesta === $esperada);
            if ($ok) {
                $juego['aciertos']++;
                $juego['puntos'] = (int) ($juego['puntos'] ?? 0) + 111;
            }

            $juego['resultado'] = [
                'ok' => $ok,
                'correcta' => $correctaTexto,
                'explicacion' => (string) ($caso['explicacion'] ?? ''),
            ];
        }
    } elseif ($nivelActual !== null && $accion === 'siguiente' && $juego['resultado'] !== null) {
        $juego['resultado'] = null;
        $juego['indice']++;
        if ($juego['indice'] >= count($nivelActual['casos'])) {
            $juego['terminado'] = true;
        }
    }

    header('Location: index.php?vista=jugar');
    exit;
}

// 5. Determinar la vista actual: inicio | jugar | guia
$vista = (string) ($_GET['vista'] ?? 'inicio');
if (!in_array($vista, ['inicio', 'jugar', 'guia'], true)) {
    $vista = 'inicio';
}

$juego = $_SESSION['juego'] ?? null;
if (is_array($juego) && !empty($juego['terminado']) && (int) $juego['nivel'] === max(array_keys($nivelesPorId ?: [1 => 1]))) {
    $correoLogin = correoDeSesion();
    if ($correoLogin !== '') {
        guardarMejorPuntaje($correoLogin, (int) ($juego['puntos'] ?? 0));
        $_SESSION['puntaje_guardado'] = true;
    }
}
$correoUsuario = correoDeSesion() ?: (string) ($_SESSION['correo_juego'] ?? '');
$hayPartidaActiva = is_array($juego) && empty($juego['terminado']);

if ($vista === 'jugar' && (!is_array($juego) || !isset($nivelesPorId[$juego['nivel']]))) {
    $vista = 'inicio';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NAVOJOA CONECTA 2.0</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<header class="encabezado">
    <div class="contenedor encabezado-fila">
        <div>
            <a href="index.php" class="marca">NAVOJOA CONECTA 2.0</a>
            <div class="subtitulo"> IMPULSO 64 TECNOLOGIA  AL  ALCACE DE LA COMUNIDAD 
                </div>
        </div>

        <nav class="menu">
            <a href="index.php" class="<?= $vista === 'inicio' ? 'activo' : '' ?>">Inicio</a>
            <?php if ($hayPartidaActiva): ?>
                <a href="index.php?vista=jugar" class="<?= $vista === 'jugar' ? 'activo' : '' ?>">Juego</a>
            <?php endif; ?>
            <a href="index.php?vista=guia" class="<?= $vista === 'guia' ? 'activo' : '' ?>">Guía</a>
        </nav>
    </div>
</header>

<main class="contenedor principal">

<?php if ($vista === 'inicio'): ?>

    <div class="caja-azul">
        <h1>Ventanilla Exprés</h1>
        <p>
            Juego sencillo para practicar documentos oficiales en ventanilla.
            Tiene <?= count($niveles) ?> niveles y <?= $totalCasos ?> casos en total.
        </p>
        <div class="acciones">
            <a href="index.php?nivel=1" class="boton boton-claro">Empezar a jugar</a>
            <a href="index.php?vista=guia" class="boton boton-azul">Ver guía</a>
        </div>
    </div>

    <div class="intro-juego">
        <button type="button" class="boton boton-azul" id="btnIntroduccion" aria-expanded="false" aria-controls="instruccionesJuego">✦ Introducción del juego</button>
        <div class="caja-crema instrucciones-ocultas" id="instruccionesJuego" hidden>
        <h2>Instrucciones del juego</h2>
        <ol class="lista">
            <li>El juego tiene <strong><?= count($niveles) ?> niveles</strong> con 3 casos cada uno (<strong><?= $totalCasos ?> casos</strong> en total). Puedes entrar al nivel que quieras desde el inicio.</li>
            <li>En los casos de <strong>elección de documento</strong> (<?= $totalEleccion ?> casos), lee la solicitud y elige el documento oficial correcto.</li>
            <li>En los casos de <strong>revisión de documentos</strong> (<?= $totalInspector ?> casos), revisa los datos y elige <strong>Aprobar</strong> o <strong>Rechazar</strong>.</li>
            <li>Después de cada respuesta verás si acertaste y una breve explicación. Al terminar los 3 casos se muestra tu resultado.</li>
            <li>Puedes consultar la <a href="index.php?vista=guia" class="enlace">Guía de documentos</a> en cualquier momento.</li>
        </ol>
        </div>
    </div>

    <div class="caja-crema">
        <h2>Elige un nivel</h2>
        <?php foreach ($niveles as $nivel): ?>
            <?php $id = (int) $nivel['id']; ?>
            <div class="caja-nivel">
                <div class="fila">
                    <strong>Nivel <?= $id ?>: <?= h((string) $nivel['nombre']) ?></strong>
                    <span class="etiqueta"><?= h((string) ($nivel['mecanica'] ?? '3 casos')) ?></span>
                </div>
                <p><?= h((string) $nivel['descripcion']) ?></p>
                <a href="index.php?nivel=<?= $id ?>" class="boton boton-claro">Jugar Nivel <?= $id ?></a>
            </div>
        <?php endforeach; ?>
    </div>

    <?php
        $archivoPuntajes = __DIR__ . '/data/puntuaciones.json';
        $tablaPuntajes = is_file($archivoPuntajes) ? json_decode((string) file_get_contents($archivoPuntajes), true) : [];
        if (!is_array($tablaPuntajes)) $tablaPuntajes = [];
        usort($tablaPuntajes, static fn($a, $b) => (int) ($b['puntos'] ?? 0) <=> (int) ($a['puntos'] ?? 0));
        $tablaPuntajes = array_slice($tablaPuntajes, 0, 10);
    ?>
    <div class="caja-crema">
        <h2>🏆 Mejores puntuaciones</h2>
        <?php if ($tablaPuntajes): ?>
            <ol class="lista tabla-records">
                <?php foreach ($tablaPuntajes as $registro): ?>
                    <li><strong><?= h(correoVisible((string) ($registro['correo'] ?? 'Jugador'))) ?></strong> — <?= (int) ($registro['puntos'] ?? 0) ?> puntos</li>
                <?php endforeach; ?>
            </ol>
        <?php else: ?>
            <p>Aún no hay récords guardados. ¡Sé el primero en completar el juego!</p>
        <?php endif; ?>
    </div>

    <div class="caja-crema">
        <h2>Documentos del juego</h2>
        <ul class="lista">
            <?php foreach ($documentos as $doc): ?>
                <li><strong><?= h($doc['nombre']) ?>:</strong> <?= h($doc['resumen']) ?>.</li>
            <?php endforeach; ?>
        </ul>
    </div>

<?php elseif ($vista === 'jugar'): ?>
    <?php
        $nivelId = (int) $juego['nivel'];
        $nivelActual = $nivelesPorId[$nivelId];
        $casosNivel = $nivelActual['casos'];
        $totalNivel = count($casosNivel);
    ?>

    <?php if (!empty($juego['terminado'])): ?>
        <?php
            $aciertos = (int) $juego['aciertos'];
            $aprobado = ($aciertos >= 2);
        ?>

        <div class="caja-azul">
            <h1><?= $aprobado ? '¡Felicidades!' : 'Inténtalo de nuevo' ?></h1>
            <p>Nivel <?= $nivelId ?>: <?= h((string) $nivelActual['nombre']) ?></p>
        </div>

        <div class="caja-crema">
            <div class="resultado <?= $aprobado ? 'resultado-bien' : 'resultado-mal' ?>">
                <?php if ($aciertos === $totalNivel): ?>
                    <h3>¡Felicidades, lograste un resultado perfecto!</h3>
                    <p>Contestaste correctamente los <?= $aciertos ?> de <?= $totalNivel ?> casos de este nivel. ¡Excelente trabajo!</p>
                <?php elseif ($aprobado): ?>
                    <h3>¡Felicidades, aprobaste el nivel!</h3>
                    <p>Obtuviste <?= $aciertos ?> de <?= $totalNivel ?> aciertos. ¡Muy bien hecho!</p>
                <?php else: ?>
                    <h3>No aprobaste esta vez. ¡Inténtalo de nuevo!</h3>
                    <p>Obtuviste <?= $aciertos ?> de <?= $totalNivel ?> aciertos. Repasa la guía de documentos y vuelve a intentarlo.</p>
                <?php endif; ?>
            </div>

            <div class="caja-blanca">
                <h2>Aciertos: <?= $aciertos ?> de <?= $totalNivel ?></h2>
                <div class="puntaje-final">🏆 Puntaje acumulado: <strong><?= (int) ($juego['puntos'] ?? 0) ?> puntos</strong></div>
                <?php if ($nivelId === max(array_keys($nivelesPorId ?: [1 => 1])) && empty($_SESSION['puntaje_guardado'])): ?>
                    <form method="post" class="guardar-puntaje">
                        <input type="hidden" name="accion" value="guardar_puntaje">
                        <?php if ($correoUsuario === ''): ?>
                            <label for="correoPuntaje">Correo electrónico para guardar tu récord</label>
                            <input type="email" id="correoPuntaje" name="correo" placeholder="tucorreo@ejemplo.com" required>
                        <?php else: ?>
                            <p>Se guardará con: <strong><?= h($correoUsuario) ?></strong></p>
                        <?php endif; ?>
                        <?php if (!empty($_SESSION['error_correo'])): ?><p class="error-correo"><?= h((string) $_SESSION['error_correo']) ?></p><?php unset($_SESSION['error_correo']); endif; ?>
                        <button type="submit" class="boton boton-azul">Guardar mi mejor puntaje</button>
                    </form>
                <?php elseif (!empty($_SESSION['puntaje_guardado'])): ?>
                    <p class="guardado-ok">✓ Tu mejor puntaje quedó guardado en este localhost.</p>
                <?php endif; ?>

                <div class="acciones">
                    <?php if ($aprobado && isset($nivelesPorId[$nivelId + 1])): ?>
                        <a href="index.php?nivel=<?= $nivelId + 1 ?>" class="boton boton-azul">Siguiente nivel (Nivel <?= $nivelId + 1 ?>)</a>
                    <?php endif; ?>
                    <a href="index.php?nivel=<?= $nivelId ?>" class="boton <?= $aprobado ? 'boton-secundario' : 'boton-azul' ?>">
                        <?= $aprobado ? 'Volver a jugar' : 'Intentar de nuevo' ?>
                    </a>
                    <?php if (!$aprobado): ?>
                        <a href="index.php?vista=guia" class="boton boton-secundario">Ver guía</a>
                    <?php endif; ?>
                    <a href="index.php" class="boton boton-secundario">Volver al inicio</a>
                </div>
            </div>
        </div>

    <?php else: ?>
        <?php
            $indice = (int) $juego['indice'];
            $caso = $casosNivel[$indice];
            $tipo = (string) ($caso['tipo'] ?? 'eleccion');
            $resultado = $juego['resultado'];
        ?>

        <div class="caja-crema">
            <div class="caja-blanca fila">
                <div>
                    <strong>Nivel <?= $nivelId ?>: <?= h((string) $nivelActual['nombre']) ?></strong>
                    <div>Caso <?= $indice + 1 ?> de <?= $totalNivel ?></div>
                </div>
                <div class="marcador">
                    <span>Aciertos: <strong><?= (int) $juego['aciertos'] ?> / <?= $totalNivel ?></strong></span>
                    <span>⭐ Puntaje: <strong><?= (int) ($juego['puntos'] ?? 0) ?></strong></span>
                </div>
            </div>

            <?php if ($tipo === 'eleccion'): ?>
                <div class="caja-blanca">
                    <div class="etiqueta-gris"><?= h((string) ($caso['ciudadano'] ?? 'Ciudadano')) ?></div>
                    <p class="texto-caso">“<?= h((string) $caso['solicitud']) ?>”</p>
                    <p>Elige el documento oficial correcto:</p>
                </div>
            <?php else: ?>
                <?php $docInfo = $documentos[(string) ($caso['documento'] ?? 'curp')] ?? $documentos['curp']; ?>
                <div class="caja-blanca">
                    <div class="etiqueta-gris">Revisión de documento</div>
                    <h2><?= h($docInfo['nombre']) ?></h2>
                    <p><strong>Trámite:</strong> <?= h((string) ($caso['contexto'] ?? '')) ?></p>

                    <table class="tabla-datos">
                        <?php foreach (($caso['campos'] ?? []) as $campo => $valor): ?>
                            <tr>
                                <th><?= h($etiquetas[$campo] ?? ucfirst((string) $campo)) ?></th>
                                <td><?= h((string) $valor) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            <?php endif; ?>

            <?php if ($resultado === null): ?>
                <?php if ($tipo === 'eleccion'): ?>
                    <form method="post" action="index.php?vista=jugar" class="opciones">
                        <input type="hidden" name="accion" value="responder">
                        <?php foreach ($documentos as $docId => $doc): ?>
                            <button type="submit" name="respuesta" value="<?= h($docId) ?>" class="opcion">
                                <strong><?= h($doc['nombre']) ?></strong>
                                <span><?= h($doc['resumen']) ?></span>
                            </button>
                        <?php endforeach; ?>
                    </form>
                <?php else: ?>
                    <form method="post" action="index.php?vista=jugar" class="acciones">
                        <input type="hidden" name="accion" value="responder">
                        <button type="submit" name="respuesta" value="aprobar" class="boton boton-verde">Aprobar documento</button>
                        <button type="submit" name="respuesta" value="rechazar" class="boton boton-rojo">Rechazar documento</button>
                    </form>
                <?php endif; ?>
            <?php else: ?>
                <div class="resultado <?= $resultado['ok'] ? 'resultado-bien' : 'resultado-mal' ?>" data-correcto="<?= $resultado['ok'] ? '1' : '0' ?>">
                    <h3><?= $resultado['ok'] ? 'Correcto' : ('Incorrecto - Respuesta correcta: ' . h($resultado['correcta'])) ?></h3>
                    <p><?= h($resultado['explicacion']) ?></p>

                    <form method="post" action="index.php?vista=jugar">
                        <input type="hidden" name="accion" value="siguiente">
                        <button type="submit" class="boton boton-azul">
                            <?= ($indice + 1 < $totalNivel) ? 'Siguiente caso' : 'Ver resultado final' ?>
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>

    <?php endif; ?>

<?php elseif ($vista === 'guia'): ?>

    <div class="caja-azul">
        <h1>Guía de documentos</h1>
        <p>Información básica de los 5 documentos oficiales del juego.</p>
        <div class="acciones">
            <?php if ($hayPartidaActiva): ?>
                <a href="index.php?vista=jugar" class="boton boton-claro">Volver al juego</a>
            <?php else: ?>
                <a href="index.php" class="boton boton-claro">Volver al inicio</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="caja-crema">
        <?php foreach ($documentos as $doc): ?>
            <div class="caja-blanca">
                <h2><?= h($doc['nombre']) ?></h2>
                <p><strong>Qué es:</strong> <?= h($doc['que_es']) ?></p>
                <p><strong>Para qué sirve:</strong> <?= h($doc['para_que']) ?></p>
                <p><strong>Qué revisar:</strong> <?= h($doc['que_revisar']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>

<?php endif; ?>

</main>

<footer class="pie">
    <div class="contenedor">Ventanilla Exprés - Simulador de trámites ciudadanos</div>
</footer>

<script>
// Introducción desplegable: las instrucciones no aparecen al cargar la página.
const btnIntro = document.getElementById('btnIntroduccion');
const instrucciones = document.getElementById('instruccionesJuego');
if (btnIntro && instrucciones) {
    btnIntro.addEventListener('click', () => {
        const mostrar = instrucciones.hidden;
        instrucciones.hidden = !mostrar;
        btnIntro.setAttribute('aria-expanded', String(mostrar));
        btnIntro.textContent = mostrar ? '✦ Ocultar introducción' : '✦ Introducción del juego';
    });
}

// Efectos cortos con Web Audio: no requiere archivos externos.
let audioContexto;
function tono(frecuencia, duracion, tipo = 'sine') {
    try {
        audioContexto = audioContexto || new (window.AudioContext || window.webkitAudioContext)();
        const oscilador = audioContexto.createOscillator();
        const volumen = audioContexto.createGain();
        oscilador.type = tipo;
        oscilador.frequency.value = frecuencia;
        volumen.gain.setValueAtTime(0.08, audioContexto.currentTime);
        volumen.gain.exponentialRampToValueAtTime(0.001, audioContexto.currentTime + duracion);
        oscilador.connect(volumen); volumen.connect(audioContexto.destination);
        oscilador.start(); oscilador.stop(audioContexto.currentTime + duracion);
    } catch (e) { /* El juego sigue funcionando si el navegador bloquea el audio. */ }
}
const resultadoSonido = document.querySelector('.resultado[data-correcto]');
if (resultadoSonido) {
    if (resultadoSonido.dataset.correcto === '1') { tono(660, .12); setTimeout(() => tono(880, .16), 130); }
    else { tono(220, .22, 'triangle'); }
}
document.querySelectorAll('.opcion, .boton').forEach(elemento => {
    elemento.addEventListener('click', () => {
        if (!elemento.closest('form') || elemento.classList.contains('boton')) tono(520, .06);
    });
});
</script>

<footer class="footer-equipo">
    <h3>INTEGRANTES DEL EQUIPO</h3>

    <div class="integrantes">
        <p>Daniel Andres Chairez</p>
        <p>Ingrid Montserrat Castillo Hernandez</p>
        <p>Priscila Fernanda Hernandez Salazar</p>
        <p>Danna Fabiola Robles Encinas</p>
        <p>Danna Sofia Ramirez Felix</p>
    </div>

    <div class="footer-final">
        Jueguito-Pingo 
    </div>
</footer>

</body>
</html>
</body>
</html>
