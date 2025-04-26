<?php
// Iniciar sesión para mostrar mensajes
session_start();

// Configuración de la base de datos
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'sistema_inscripcion';

// Obtener el ID de la inscripción
$id_inscripcion = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_inscripcion <= 0) {
    header("Location: index.php");
    exit;
}

// Conexión a la base de datos
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Obtener datos de la inscripción
$sql = "SELECT * FROM inscripciones_festival WHERE id = $id_inscripcion";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    header("Location: index.php");
    exit;
}

$inscripcion = $result->fetch_assoc();
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmación de Inscripción - Festival Internacional Ipiales</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome para íconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #1a3a6c;
            --secondary-color: #0f61a6;
            --accent-color: #f8b500;
            --text-color: #333;
            --light-bg: #f5f7fa;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-color);
            background-color: #f0f2f5;
        }
        
        .header {
            background-color: var(--primary-color);
            color: white;
            padding: 20px 0;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .header img {
            max-height: 80px;
        }
        
        .header-content {
            display: flex;
            align-items: center;
        }
        
        .header-title {
            margin-left: 20px;
        }
        
        .header-title h1 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0;
        }
        
        .header-title p {
            font-size: 1.2rem;
            margin-bottom: 0;
            opacity: 0.9;
        }
        
        .confirmation-container {
            background-color: white;
            border-radius: 8px;
            padding: 40px;
            box-shadow: 0 0 20px rgba(0,0,0,0.08);
            margin-bottom: 40px;
        }
        
        .success-icon {
            font-size: 5rem;
            color: #28a745;
            margin-bottom: 20px;
        }
        
        .detail-item {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        
        .detail-label {
            font-weight: 600;
        }
        
        .btn-primary {
            background-color: var(--secondary-color);
            border: none;
            padding: 10px 25px;
            font-weight: 600;
        }
        
        .btn-primary:hover {
            background-color: var(--primary-color);
        }
        
        .footer {
            background-color: var(--primary-color);
            color: white;
            text-align: center;
            padding: 15px 0;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="header-logo">
                    <img src="/api/placeholder/80/80" alt="Logo Alcaldía de Ipiales" class="img-fluid">
                </div>
                <div class="header-title">
                    <h1>XVII FESTIVAL INTERNACIONAL</h1>
                    <p>IPIALES CUNA DE GRANDES TRÍOS</p>
                </div>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="confirmation-container text-center">
                    <i class="fas fa-check-circle success-icon"></i>
                    <h2 class="mb-4">¡Inscripción Completada con Éxito!</h2>
                    <p class="lead mb-4">Su propuesta para el diseño de la imagen oficial del XVII Festival Internacional Ipiales Cuna de Grandes Tríos ha sido recibida correctamente.</p>
                    
                    <div class="alert alert-info mb-4">
                        <p class="mb-0">Número de Inscripción: <strong>#<?php echo $id_inscripcion; ?></strong></p>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="details-container text-start">
                        <h5 class="mb-3">Detalles de la Inscripción:</h5>
                        
                        <div class="row detail-item">
                            <div class="col-md-4 detail-label">Nombre del Proponente:</div>
                            <div class="col-md-8"><?php echo htmlspecialchars($inscripcion['nombre_proponente']); ?></div>
                        </div>
                        
                        <div class="row detail-item">
                            <div class="col-md-4 detail-label">Documento de Identidad:</div>
                            <div class="col-md-8"><?php echo htmlspecialchars($inscripcion['documento_identidad']); ?></div>
                        </div>
                        
                        <div class="row detail-item">
                            <div class="col-md-4 detail-label">Email:</div>
                            <div class="col-md-8"><?php echo htmlspecialchars($inscripcion['email']); ?></div>
                        </div>
                        
                        <div class="row detail-item">
                            <div class="col-md-4 detail-label">Título de la Propuesta:</div>
                            <div class="col-md-8"><?php echo htmlspecialchars($inscripcion['titulo_propuesta']); ?></div>
                        </div>
                        
                        <div class="row detail-item">
                            <div class="col-md-4 detail-label">Fecha de Inscripción:</div>
                            <div class="col-md-8"><?php echo date('d/m/Y H:i', strtotime($inscripcion['fecha_inscripcion'])); ?></div>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="text-center mt-4">
                        <p>Le informamos que su propuesta será evaluada por el comité organizador. Se comunicará el resultado a través del correo electrónico proporcionado.</p>
                        
                        <div class="mt-4">
                            <a href="index.php" class="btn btn-primary">
                                <i class="fas fa-home me-2"></i>Volver al Inicio
                            </a>
                            
                            <button type="button" class="btn btn-outline-primary ms-2" onclick="window.print()">
                                <i class="fas fa-print me-2"></i>Imprimir Comprobante
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <footer class="footer">
        <div class="container">
            <p class="mb-0">&copy; 2025 Alcaldía Municipal de Ipiales - XVII Festival Internacional Ipiales Cuna de Grandes Tríos</p>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>