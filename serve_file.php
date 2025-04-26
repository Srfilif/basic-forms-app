<?php
// Proteger carga de archivos
if (!isset($_GET['file'])) {
    http_response_code(404);
    exit('Archivo no especificado.');
}

$file = $_GET['file'];
$fullPath = __DIR__ . '/api/' . $file;

// Validar existencia
if (!file_exists($fullPath)) {
    http_response_code(404);
    exit('Archivo no encontrado.');
}

// Forzar headers para permitir la descarga
$finfo = finfo_open(FILEINFO_MIME_TYPE);
header('Content-Type: ' . finfo_file($finfo, $fullPath));
header('Content-Length: ' . filesize($fullPath));
readfile($fullPath);
exit;
?>
