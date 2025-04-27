<?php
session_start();

/**
 * Funciones de autenticación y gestión de usuarios
 */

function loadEnv($path) {
    if (!file_exists($path)) return;
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        list($key, $value) = explode('=', $line, 2);
        $_ENV[trim($key)] = trim($value);
    }
}

function conectarDB() {
    loadEnv(__DIR__ . '/.env');
    
    // Conexión segura a la base de datos
    $conn = new mysqli(
        $_ENV['DB_HOST'],
        $_ENV['DB_USER'],
        $_ENV['DB_PASS'],
        $_ENV['DB_NAME']
    );
    
    if ($conn->connect_error) {
        die("Error de conexión: " . $conn->connect_error);
    }
    
    $conn->set_charset("utf8");
    return $conn;
}

/**
 * Verificar credenciales de usuario
 */
function verificarUsuario($username, $password) {
    $conn = conectarDB();
    
    // Preparar consulta para evitar inyección SQL
    $stmt = $conn->prepare("SELECT id, username, password, nombre_completo, email, rol, intentos_fallidos, activo FROM usuarios WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Verificar si la cuenta está activa
        if ($user['activo'] == 0) {
            $stmt->close();
            $conn->close();
            return ["exito" => false, "mensaje" => "Cuenta desactivada. Contacte al administrador."];
        }
        
        // Verificar si hay demasiados intentos fallidos
        if ($user['intentos_fallidos'] >= 5) {
            // Bloquear cuenta
            $updateStmt = $conn->prepare("UPDATE usuarios SET activo = 0 WHERE id = ?");
            $updateStmt->bind_param("i", $user['id']);
            $updateStmt->execute();
            $updateStmt->close();
            
            $stmt->close();
            $conn->close();
            return ["exito" => false, "mensaje" => "Cuenta bloqueada por demasiados intentos fallidos."];
        }
        
        // Verificar contraseña
        if (password_verify($password, $user['password'])) {
            // Actualizar último acceso y reiniciar intentos fallidos
            $updateStmt = $conn->prepare("UPDATE usuarios SET ultimo_acceso = NOW(), intentos_fallidos = 0 WHERE id = ?");
            $updateStmt->bind_param("i", $user['id']);
            $updateStmt->execute();
            $updateStmt->close();
            
            $stmt->close();
            $conn->close();
            
            // Eliminar la contraseña del array antes de devolverlo
            unset($user['password']);
            return ["exito" => true, "usuario" => $user];
        } else {
            // Incrementar intentos fallidos
            $updateStmt = $conn->prepare("UPDATE usuarios SET intentos_fallidos = intentos_fallidos + 1 WHERE id = ?");
            $updateStmt->bind_param("i", $user['id']);
            $updateStmt->execute();
            $updateStmt->close();
            
            $stmt->close();
            $conn->close();
            return ["exito" => false, "mensaje" => "Contraseña incorrecta."];
        }
    } else {
        $stmt->close();
        $conn->close();
        return ["exito" => false, "mensaje" => "Usuario no encontrado."];
    }
}

/**
 * Iniciar sesión y crear variables de sesión
 */
function iniciarSesion($user) {
    $_SESSION['loggedin'] = true;
    $_SESSION['id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['nombre_completo'] = $user['nombre_completo'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['rol'] = $user['rol'];
    $_SESSION['ultima_actividad'] = time();
}

/**
 * Cerrar sesión y limpiar variables
 */
function cerrarSesion() {
    $_SESSION = array();
    
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }
    
    session_destroy();
}

/**
 * Verificar si el usuario está autenticado
 */
function estaAutenticado() {
    if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
        return false;
    }
    
    // Verificar tiempo de inactividad (30 minutos)
    if (time() - $_SESSION['ultima_actividad'] > 1800) {
        cerrarSesion();
        return false;
    }
    
    // Actualizar tiempo de última actividad
    $_SESSION['ultima_actividad'] = time();
    return true;
}

/**
 * Verificar si el usuario tiene un rol específico
 */
function tienePermiso($roles) {
    if (!estaAutenticado()) {
        return false;
    }
    
    if (!is_array($roles)) {
        $roles = [$roles];
    }
    
    return in_array($_SESSION['rol'], $roles);
}

/**
 * Crear un nuevo usuario
 */
function crearUsuario($username, $password, $nombre_completo, $email, $rol = 'usuario') {
    $conn = conectarDB();
    
    // Verificar si el usuario ya existe
    $stmt = $conn->prepare("SELECT id FROM usuarios WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $stmt->close();
        $conn->close();
        return ["exito" => false, "mensaje" => "El nombre de usuario o email ya está en uso."];
    }
    
    // Hashear la contraseña
    $hash = password_hash($password, PASSWORD_DEFAULT);
    
    // Insertar nuevo usuario
    $stmt = $conn->prepare("INSERT INTO usuarios (username, password, nombre_completo, email, rol) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $username, $hash, $nombre_completo, $email, $rol);
    
    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        return ["exito" => true, "mensaje" => "Usuario creado correctamente."];
    } else {
        $stmt->close();
        $conn->close();
        return ["exito" => false, "mensaje" => "Error al crear el usuario."];
    }
}

/**
 * Obtener información del usuario actual
 */
function obtenerUsuarioActual() {
    if (!estaAutenticado()) {
        return null;
    }
    
    $conn = conectarDB();
    $stmt = $conn->prepare("SELECT id, username, nombre_completo, email, rol FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $stmt->close();
        $conn->close();
        return $user;
    }
    
    $stmt->close();
    $conn->close();
    return null;
}