<?php
// Asegúrate de que no haya espacios o saltos de línea antes de la apertura de PHP
// Inicializa el buffer de salida para evitar problemas con headers
ob_start();

// Iniciar sesión si es necesario
if (file_exists('includes/auth.php')) {
    require_once 'includes/auth.php';
} elseif (file_exists('auth.php')) {
    require_once 'auth.php';
}

// Obtener la ruta de la URL
$request_uri = $_SERVER['REQUEST_URI'];

// Eliminar cualquier query string de la URL
$request_uri = strtok($request_uri, '?');

// Eliminar la carpeta base si existe (ajusta esto según la estructura de tu servidor)
// Por ejemplo, si tu aplicación está en http://localhost/inscripcion/
$base_path = '/inscripcion'; // Ajusta esto a tu ruta base
$request_uri = str_replace($base_path, '', $request_uri);

// Asegurarse de que la URI comienza con una barra
if (substr($request_uri, 0, 1) !== '/') {
    $request_uri = '/' . $request_uri;
}

// Eliminar barras finales
$request_uri = rtrim($request_uri, '/');

// Si la URI está vacía después de eliminar la ruta base, establecerla como "/"
if ($request_uri === '') {
    $request_uri = '/';
}

// Definir rutas y sus archivos correspondientes
$routes = [
    '/trios/form' => 'trios_view_form.php',
    '/trios/manage/edit' => 'trios_edit_form.php'
    // Añade más rutas según sea necesario
];

// Comprobar si existe la ruta solicitada
if (array_key_exists($request_uri, $routes)) {
    $file_to_include = $routes[$request_uri];
    
    // Verificar si el archivo existe
    if (file_exists($file_to_include)) {
        require_once $file_to_include;
    } else {
        // Mostrar error 404 si el archivo no existe
        header("HTTP/1.0 404 Not Found");
        echo "<h1>Error 404</h1>";
        echo "<p>El archivo para esta ruta no existe.</p>";
    }
} else {
    // Ruta no definida
    header("HTTP/1.0 404 Not Found");
    echo "<h1>Error 404</h1>";
    echo "<p>La página que buscas no existe.</p>";
}

// Enviar el buffer de salida al navegador
ob_end_flush();
?>