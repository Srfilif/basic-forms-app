<?php
// Configuración de la base de datos
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'sistema_inscripcion';

// Conexión a la base de datos
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtener datos personales del formulario
    $nombres = $conn->real_escape_string($_POST['nombres']);
    $documento = $conn->real_escape_string($_POST['documento']);
    $telefono = $conn->real_escape_string($_POST['telefono']);
    $email = $conn->real_escape_string($_POST['email']);
    $ciudad = $conn->real_escape_string($_POST['ciudad']);
    
    // Datos de la propuesta
    $titulo_propuesta = $conn->real_escape_string($_POST['titulo_propuesta']);
    $descripcion = $conn->real_escape_string($_POST['descripcion']);
    $concepto = isset($_POST['concepto']) ? $conn->real_escape_string($_POST['concepto']) : '';
    
    // Observaciones y términos
    $observaciones = isset($_POST['observaciones']) ? $conn->real_escape_string($_POST['observaciones']) : '';
    $aceptar_terminos = isset($_POST['aceptar_terminos']) ? 1 : 0;
    
    // Crear estructura de carpetas
    $fecha_actual = date('d-m-Y');
    $carpeta_fecha = 'uploads/' . $fecha_actual;
    $carpeta_usuario = $carpeta_fecha . '/' . $nombres . '_' . $documento;
    
    if (!file_exists($carpeta_fecha)) {
        mkdir($carpeta_fecha, 0777, true);
    }
    
    if (!file_exists($carpeta_usuario)) {
        mkdir($carpeta_usuario, 0777, true);
    }
    
    // Función para subir archivos
    function subirArchivo($file, $carpeta, $nombre_campo, $extensiones_permitidas = ['pdf']) {
        $nombre_archivo = basename($file['name']);
        $extension = strtolower(pathinfo($nombre_archivo, PATHINFO_EXTENSION));
        
        // Validar extensión
        if (!in_array($extension, $extensiones_permitidas)) {
            return ['error' => "El $nombre_campo debe ser un archivo con formato válido (" . implode(', ', $extensiones_permitidas) . ")"];
        }
        
        $nombre_unico = $nombre_campo . '_' . uniqid() . '.' . $extension;
        $ruta_destino = $carpeta . '/' . $nombre_unico;
        
        if (move_uploaded_file($file['tmp_name'], $ruta_destino)) {
            return ['success' => $ruta_destino];
        } else {
            return ['error' => "Error al subir el $nombre_campo"];
        }
    }
    
    // Subir documentos con validación de formatos específicos
    $propuesta_pdf = subirArchivo($_FILES['propuesta_pdf'], $carpeta_usuario, 'propuesta_pdf', ['pdf', 'tiff']);
    $propuesta_jpg = subirArchivo($_FILES['propuesta_jpg'], $carpeta_usuario, 'propuesta_jpg', ['jpg', 'jpeg']);
    $resena_obra = subirArchivo($_FILES['reseña_obra'], $carpeta_usuario, 'resena_obra', ['doc', 'docx']);
    $documento_identidad = subirArchivo($_FILES['documento_identidad'], $carpeta_usuario, 'documento_identidad', ['pdf', 'jpg', 'jpeg', 'png']);
    $otros_documentos = isset($_FILES['otros_documentos']) && $_FILES['otros_documentos']['name'] != '' ? 
                        subirArchivo($_FILES['otros_documentos'], $carpeta_usuario, 'otros_documentos', ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png']) : 
                        ['success' => ''];
    
    // Verificar errores en la subida de archivos
    $errores = [];
    if (isset($propuesta_pdf['error'])) $errores[] = $propuesta_pdf['error'];
    if (isset($propuesta_jpg['error'])) $errores[] = $propuesta_jpg['error'];
    if (isset($resena_obra['error'])) $errores[] = $resena_obra['error'];
    if (isset($documento_identidad['error'])) $errores[] = $documento_identidad['error'];
    if (isset($otros_documentos['error'])) $errores[] = $otros_documentos['error'];
    
    if (empty($errores)) {
        // Insertar en la base de datos
        $sql = "INSERT INTO inscripciones_festival (
            nombre_proponente, documento_identidad, telefono, email, ciudad_origen,
            titulo_propuesta, descripcion_propuesta, concepto_propuesta,
            ruta_propuesta_pdf, ruta_propuesta_jpg, ruta_resena_obra, 
            ruta_documento_identidad, ruta_otros_documentos,
            aceptar_terminos, observaciones, fecha_inscripcion
        ) VALUES (
            '$nombres', '$documento', '$telefono', '$email', '$ciudad',
            '$titulo_propuesta', '$descripcion', '$concepto',
            '" . $propuesta_pdf['success'] . "', 
            '" . $propuesta_jpg['success'] . "', 
            '" . $resena_obra['success'] . "', 
            '" . $documento_identidad['success'] . "', 
            '" . $otros_documentos['success'] . "',
            $aceptar_terminos, '$observaciones', NOW()
        )";
        
        if ($conn->query($sql) === TRUE) {
            $mensaje_exito = "¡Inscripción realizada con éxito!";
            $id_inscripcion = $conn->insert_id;
            
            // Redirigir a página de confirmación
            header("Location: confirmacion.php?id=" . $id_inscripcion);
            exit;
        } else {
            $errores[] = "Error al guardar en la base de datos: " . $conn->error;
        }
    }
    
    // Si hay errores, redirigir al formulario con los errores
    if (!empty($errores)) {
        session_start();
        $_SESSION['errores'] = $errores;
        $_SESSION['form_data'] = $_POST; // Guardar datos del formulario para recuperarlos
        header("Location: index.php?error=1");
        exit;
    }
}
?>