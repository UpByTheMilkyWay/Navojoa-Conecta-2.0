
<?php
$tarifa = 1.50;
$error = "";
$resultados = [];
$totalKwh = 0;
$totalCosto = 0;

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $error = "Primero debes ingresar a la calculadora desde la página principal.";
} else {
    $aparatos = $_POST["aparato"] ?? [];
    $watts = $_POST["watts"] ?? [];
    $horas = $_POST["horas"] ?? [];
    $dias = $_POST["dias"] ?? [];
    $cantidades = $_POST["cantidad"] ?? [];

    $totalRegistros = count($aparatos);

    if (
        $totalRegistros === 0 ||
        count($watts) !== $totalRegistros ||
        count($horas) !== $totalRegistros ||
        count($dias) !== $totalRegistros ||
        count($cantidades) !== $totalRegistros
    ) {
        $error = "Los datos recibidos no son válidos.";
    } else {
        for ($i = 0; $i < $totalRegistros; $i++) {
            $nombre = trim((string)$aparatos[$i]);
            $potencia = filter_var($watts[$i], FILTER_VALIDATE_FLOAT);
            $usoHoras = filter_var($horas[$i], FILTER_VALIDATE_FLOAT);
            $usoDias = filter_var($dias[$i], FILTER_VALIDATE_INT);
            $cantidad = filter_var($cantidades[$i], FILTER_VALIDATE_INT);

            if (
                $nombre === "" ||
                $potencia === false ||
                $usoHoras === false ||
                $usoDias === false ||
                $cantidad === false ||
                $potencia < 0 ||
                $potencia > 10000 ||
                $usoHoras < 0 ||
                $usoHoras > 24 ||
                $usoDias < 0 ||
                $usoDias > 31 ||
                $cantidad < 0 ||
                $cantidad > 100
            ) {
                $error = "Uno o más datos son incorrectos. Revisa los valores ingresados.";
                break;
            }

            $consumo = ($potencia * $usoHoras * $usoDias * $cantidad) / 1000;
            $costo = $consumo * $tarifa;

            $resultados[] = [
                "nombre" => $nombre,
                "watts" => $potencia,
                "horas" => $usoHoras,
                "dias" => $usoDias,
                "cantidad" => $cantidad,
                "kwh" => $consumo,
                "costo" => $costo
            ];

            $totalKwh += $consumo;
            $totalCosto += $costo;
        }
    }
}

function pesos($numero) {
    return "$" . number_format($numero, 2) . " MXN";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado | Calculadora CFE</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<header class="encabezado">
    <div class="logo">
        <span class="logo-icono">⚡</span>
        <div>
            <h1>CFE Conecta</h1>
            <p>Resultados de consumo eléctrico</p>
        </div>
    </div>
</header>

<section class="seccion">
    <div class="titulo-seccion">
        <span>RESULTADOS</span>
        <h2>Tu consumo eléctrico</h2>
        <p>Estos son los resultados de los datos que ingresaste.</p>
    </div>

    <div class="calculadora-contenedor">

        <?php if ($error !== ""): ?>

            <div class="aviso">
                <h3>No se pudo realizar el cálculo</h3>
                <p><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></p>
            </div>

        <?php else: ?>

            <h3>Detalle por aparato</h3>

            <div class="tabla-calculadora">
                <div class="fila-calculadora fila-titulos">
                    <span>Aparato</span>
                    <span>Watts</span>
                    <span>Horas</span>
                    <span>Días</span>
                    <span>Cantidad</span>
                </div>

                <?php foreach ($resultados as $resultado): ?>
                    <div class="fila-calculadora">
                        <span>
                            <?php echo htmlspecialchars($resultado["nombre"], ENT_QUOTES, "UTF-8"); ?>
                        </span>
                        <span><?php echo number_format($resultado["watts"], 0); ?></span>
                        <span><?php echo number_format($resultado["horas"], 1); ?></span>
                        <span><?php echo $resultado["dias"]; ?></span>
                        <span><?php echo $resultado["cantidad"]; ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="informacion-destacada">
                <h3>Consumo total</h3>
                <p class="ejemplo">
                    <?php echo number_format($totalKwh, 2); ?> kWh
                </p>

                <h3>Costo estimado</h3>
                <p class="ejemplo">
                    <?php echo pesos($totalCosto); ?>
                </p>

                <p>
                    Tarifa didáctica utilizada:
                    <?php echo pesos($tarifa); ?> por kWh.
                </p>
            </div>

            <div class="formula">
                <h3>¿Cómo se calculó?</h3>
                <p>
                    Consumo = (Watts × horas × días × cantidad) ÷ 1000.
                </p>
                <p>
                    Costo estimado = consumo total × tarifa didáctica.
                </p>
            </div>

            <div class="aviso">
                <strong>Nota:</strong> Este resultado es una estimación
                educativa. No es el importe oficial de tu recibo de CFE.
                El cobro real depende de la tarifa aplicable, el periodo,
                la región y otros conceptos del recibo.
            </div>

        <?php endif; ?>

        <div class="centro">
            <a href="index.html#calculadora" class="boton">
                Regresar a la calculadora
            </a>
            <button class="boton" onclick="window.print()">
                Imprimir resultados
            </button>
        </div>

    </div>
</section>

<footer>
    <h3>CFE Conecta · Navojoa Conecta 2.0</h3>
    <p>CBTis No. 64 · Equipo 4</p>
</footer>

</body>
</html>
