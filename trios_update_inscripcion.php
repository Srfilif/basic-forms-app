<?php
require_once 'includes/auth.php';
$conn = conectarDB();

// Verificar que el usuario tiene permisos de administrador
if (!esAdmin()) {
    header('Location: index.php');
    exit();
}

// Verificar si se recibió un ID válido
if (!isset($_POST['id']) || empty($_POST['id']) || !is_numeric($_POST['id'])) {
    $_SESSION['mensaje'] = [
        'tipo' => 'danger',
        'texto' => 'ID de inscripción no válido'
    ];
    header('Location: view_inscripciones.php');
    exit();
}

$id_inscripcion = intval($_POST['id']);

// Verificar que exista la inscripción
$query_check = "SELECT id FROM inscripciones_festival WHERE id = ?";
$stmt_check = $conn->prepare($query_check);
$stmt_check->bind_param("i", $id_inscripcion);
$stmt_check->execute();
$result_check = $stmt_check->get_result();

if ($result_check->num_rows === 0) {
    $_SESSION['mensaje'] = [
        'tipo' => 'danger',
        'texto' => 'La inscripción solicitada no existe'
    ];
    header('Location: view_inscripciones.php');
    exit();
}

// Determinar el tipo de actualización (estado u observación)
$tipo_actualizacion = '';
$mensaje_exito = '';
$update_query = '';
$fecha_actual = date('Y-m-d H:i:s');

// Caso 1: Actualizar estado
if (isset($_POST['estado']) && !empty($_POST['estado'])) {
    $estado = $_POST['estado'];
    $estados_validos = ['Pendiente', 'Aprobado', 'Rechazado'];
    
    if (!in_array($estado, $estados_validos)) {
        $_SESSION['mensaje'] = [
            'tipo' => 'danger',
            'texto' => 'Estado no válido'
        ];
        header("Location: ver_inscripcion.php?id=$id_inscripcion");
        exit();
    }
    
    $tipo_actualizacion = 'estado';
    $update_query = "UPDATE inscripciones_festival SET estado = ? WHERE id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("si", $estado, $id_inscripcion);
    $mensaje_exito = "El estado de la inscripción ha sido actualizado a '$estado'";
    
    // Registrar cambio de estado en las observaciones si se proporciona un comentario
    if (isset($_POST['comentario_estado']) && !empty($_POST['comentario_estado'])) {
        $comentario = trim($_POST['comentario_estado']);
        $comentario = "CAMBIO DE ESTADO A '$estado': " . $comentario;
        
        // Obtener observaciones actuales
        $query_obs = "SELECT observaciones FROM inscripciones_festival WHERE id = ?";
        $stmt_obs = $conn->prepare($query_obs);
        $stmt_obs->bind_param("i", $id_inscripcion);
        $stmt_obs->execute();
        $result_obs = $stmt_obs->get_result();
        $inscripcion = $result_obs->fetch_assoc();
        
        // Agregar nueva observación al inicio
        $observaciones_nuevas = $comentario;
        if (!empty($inscripcion['observaciones'])) {
            $observaciones_nuevas .= "\n\n" . $inscripcion['observaciones'];
        }
        
        // Actualizar observaciones
        $query_update_obs = "UPDATE inscripciones_festival SET observaciones = ? WHERE id = ?";
        $stmt_update_obs = $conn->prepare($query_update_obs);
        $stmt_update_obs->bind_param("si", $observaciones_nuevas, $id_inscripcion);
        $stmt_update_obs->execute();
    }
}
// Caso 2: Agregar observación
elseif (isset($_POST['observacion']) && !empty($_POST['observacion'])) {
    $observacion = trim($_POST['observacion']);
    
    // Obtener observaciones actuales
    $query_obs = "SELECT observaciones FROM inscripciones_festival WHERE id = ?";
    $stmt_obs = $conn->prepare($query_obs);
    $stmt_obs->bind_param("i", $id_inscripcion);
    $stmt_obs->execute();
    $result_obs = $stmt_obs->get_result();
    $inscripcion = $result_obs->fetch_assoc();
    
    // Preparar nueva observación con fecha y hora
    $nueva_observacion = "[" . date('d/m/Y H:i') . "] " . $observacion;
    
    // Agregar nueva observación al inicio
    $observaciones_nuevas = $nueva_observacion;
    if (!empty($inscripcion['observaciones'])) {
        $observaciones_nuevas .= "\n\n" . $inscripcion['observaciones'];
    }
    
    $tipo_actualizacion = 'observacion';
    $update_query = "UPDATE inscripciones_festival SET observaciones = ? WHERE id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("si", $observaciones_nuevas, $id_inscripcion);
    $mensaje_exito = "Se ha agregado una nueva observación a la inscripción";
}
// No se proporcionó ningún dato para actualizar
else {
    $_SESSION['mensaje'] = [
        'tipo' => 'warning',
        'texto' => 'No se proporcionaron datos para actualizar'
    ];
    header("Location: ver_inscripcion.php?id=$id_inscripcion");
    exit();
}

// Ejecutar la actualización
if ($stmt->execute()) {
    $_SESSION['mensaje'] = [
        'tipo' => 'success',
        'texto' => $mensaje_exito
    ];
} else {
    $_SESSION['mensaje'] = [
        'tipo' => 'danger',
        'texto' => 'Error al actualizar la inscripción: ' . $conn->error
    ];
}

// Registrar la actividad en el log del sistema (si existe una tabla de logs)
// logActividad($tipo_actualizacion, $id_inscripcion, $_SESSION['usuario_id']);

// Redirigir de vuelta a la página de detalle
header("Location: ver_inscripcion.php?id=$id_inscripcion");
exit();

/**
 * Función para comprobar si el usuario actual es administrador
 * @return bool
 */
function esAdmin() {
    // Implementa tu lógica para verificar si el usuario tiene permisos de administrador
    // Por ejemplo:
    if (isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] == 'admin') {
        return true;
    }
    return false; // Por defecto, no es admin
}

/**
 * Función para registrar actividad en el sistema (opcional)
 */
function logActividad($tipo, $id_inscripcion, $usuario_id) {
    global $conn;
    $descripcion = "Actualización de inscripción #$id_inscripcion: $tipo";
    $fecha = date('Y-m-d H:i:s');
    
    $query = "INSERT INTO log_actividad (usuario_id, accion, descripcion, fecha) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("isss", $usuario_id, $tipo, $descripcion, $fecha);
    $stmt->execute();
}
?>