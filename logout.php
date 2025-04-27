<?php
require_once '../includes/auth.php';

// Cerrar la sesión
cerrarSesion();

// Redirigir a la página de login
header("Location: login.php");
exit;