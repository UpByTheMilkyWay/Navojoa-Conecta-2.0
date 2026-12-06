<?php
// Registra únicamente el evento de consulta, sin nombres, CURP, NSS ni IP.
$carpeta = __DIR__ . DIRECTORY_SEPARATOR . 'registro';
if (!is_dir($carpeta)) {
    mkdir($carpeta, 0755, true);
}
$archivo = $carpeta . DIRECTORY_SEPARATOR . 'consultas.csv';
$fecha = date('Y-m-d H:i:s');

$fp = fopen($archivo, 'a');
if ($fp) {
    if (flock($fp, LOCK_EX)) {
        fputcsv($fp, [$fecha, 'Consulta del trámite NSS']);
        fflush($fp);
        flock($fp, LOCK_UN);
    }
    fclose($fp);
}

// Portal oficial del IMSS para asignación o localización del NSS.
header('Location: https://www.imss.gob.mx/tramites/imss02008', true, 302);
exit;
?>
