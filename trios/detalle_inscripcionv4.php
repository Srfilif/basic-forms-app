<?php
require_once '../includes/database.php';


session_start();



// Obtener ID de la inscripción y validar
$id_inscripcion = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id_inscripcion || $id_inscripcion <= 0) {
    header('Location: view_inscripciones.php?error=invalid_id');
    exit();
}

// Consulta preparada para obtener los detalles de la inscripción
$query = "SELECT * FROM inscripciones_festival WHERE id = ?";
$stmt = $conn->prepare($query);

if (!$stmt) {
    header('Location: view_inscripciones.php?error=db_error');
    exit();
}

$stmt->bind_param("i", $id_inscripcion);
$stmt->execute();
$result = $stmt->get_result();
$inscripcion = $result->fetch_assoc();

if (!$inscripcion) {
    header('Location: view_inscripciones.php?error=not_found');
    exit();
}

// Formatear fechas
$fecha_inscripcion = date('d/m/Y H:i', strtotime($inscripcion['fecha_inscripcion']));
$fecha_modificacion = date('d/m/Y H:i', strtotime($inscripcion['fecha_modificacion']));

// Función para escapar y formatear texto
function safe_output($data) {
    return nl2br(htmlspecialchars($data ?? ''));
}
?>

<!DOCTYPE html>
<html lang="es" class="semi-dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detalles de Inscripción | Sistema de Festival</title>
    
    <!-- Favicon -->
    <link rel="icon" href="../assets/images/favicon-32x32.png" type="image/png">
    
    <!-- CSS -->
    <link href="../assets/plugins/simplebar/css/simplebar.css" rel="stylesheet">
    <link href="../assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet">
    <link href="../assets/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet">
    <link href="../assets/css/pace.min.css" rel="stylesheet">
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/bootstrap-extended.css" rel="stylesheet">
    <link href="../assets/css/app.css" rel="stylesheet">
    <link href="../assets/css/icons.css" rel="stylesheet">
    <link href="../assets/css/semi-dark.css" rel="stylesheet">
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link href="../assets/plugins/fontawesome/css/all.min.css" rel="stylesheet">
    
    <!-- Estilos personalizados -->
    <style>
        .seccion {
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #eee;
        }
        .seccion:last-child {
            border-bottom: none;
        }
        .seccion-titulo {
            font-size: 1.1rem;
            color: #4a5568;
            margin-bottom: 1rem;
        }
        .info-label {
            font-weight: 500;
            color: #718096;
            font-size: 0.85rem;
        }
        .info-value {
            margin-bottom: 0.75rem;
            font-size: 0.95rem;
        }
        .documento-link {
            display: block;
            padding: 0.5rem 0;
            color: #4299e1;
            text-decoration: none;
        }
        .documento-link:hover {
            color: #2b6cb0;
            text-decoration: underline;
        }
        .badge-estado {
            font-size: 0.8rem;
            padding: 0.35rem 0.65rem;
        }
        .badge-pendiente {
            background-color: #f6ad55;
        }
        .badge-aprobado {
            background-color: #68d391;
        }
        .badge-rechazado {
            background-color: #fc8181;
        }
        .observaciones {
            background-color: #f8f9fa;
            padding: 1rem;
            border-radius: 0.25rem;
            white-space: pre-wrap;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <?php include '../components/sidebar.php'; ?>
        
        <!-- Contenido principal -->
        <div class="page-wrapper">
            <!-- Header -->
            <?php include '../components/header.php'; ?>
            
            <!-- Contenido de la página -->
            <div class="page-content">
                <div class="container">
                    <div class="row">
                        <!-- Columna principal -->
                        <div class="col-lg-8">
                            <!-- Tarjeta de información principal -->
                            <div class="card mb-4">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h3 class="mb-0"><?= safe_output($inscripcion['titulo_propuesta']) ?></h3>
                                    <span class="badge badge-estado 
                                        <?= $inscripcion['estado'] == 'Pendiente' ? 'badge-pendiente' : 
                                           ($inscripcion['estado'] == 'Aprobado' ? 'badge-aprobado' : 'badge-rechazado') ?>">
                                        <?= safe_output($inscripcion['estado']) ?>
                                    </span>
                                </div>
                                
                                <div class="card-body">
                                    <!-- Información del proponente -->
                                    <div class="seccion">
                                        <h4 class="seccion-titulo"><i class='bx bxs-user-detail' ></i> Información del Proponente</h4>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="info-label">Nombre completo</div>
                                                <div class="info-value"><?= safe_output($inscripcion['nombre_proponente']) ?></div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="info-label">Documento de identidad</div>
                                                <div class="info-value"><?= safe_output($inscripcion['documento_identidad']) ?></div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="info-label">Teléfono</div>
                                                <div class="info-value"><?= safe_output($inscripcion['telefono']) ?></div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="info-label">Email</div>
                                                <div class="info-value"><?= safe_output($inscripcion['email']) ?></div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="info-label">Ciudad de origen</div>
                                                <div class="info-value"><?= safe_output($inscripcion['ciudad_origen']) ?></div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="info-label">Fecha de inscripción</div>
                                                <div class="info-value"><?= $fecha_inscripcion ?></div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Detalles de la propuesta -->
                                    <div class="seccion">
                                        <h4 class="seccion-titulo"><i class='bx bxs-bulb' ></i> Detalles de la Propuesta</h4>
                                        <div class="info-label">Descripción</div>
                                        <div class="info-value"><?= safe_output($inscripcion['descripcion_propuesta']) ?></div>
                                        
                                        <?php if (!empty($inscripcion['concepto_propuesta'])): ?>
                                            <div class="info-label">Concepto adicional</div>
                                            <div class="info-value"><?= safe_output($inscripcion['concepto_propuesta']) ?></div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <!-- Documentos adjuntos -->
                                    <div class="seccion">
                                        <h4 class="seccion-titulo"><i class="fas fa-paperclip me-2"></i>Documentos Adjuntos</h4>
                                        <div>
                                            <?php if (!empty($inscripcion['ruta_propuesta_pdf'])): ?>
                                                <a href="<?= safe_output($inscripcion['ruta_propuesta_pdf']) ?>" class="documento-link" target="_blank">
                                                    <i class="fas fa-file-pdf me-1"></i> Propuesta en PDF
                                                </a>
                                            <?php endif; ?>
                                            
                                            <?php if (!empty($inscripcion['ruta_propuesta_jpg'])): ?>
                                                <a href="<?= safe_output($inscripcion['ruta_propuesta_jpg']) ?>" class="documento-link" target="_blank">
                                                    <i class="fas fa-file-image me-1"></i> Imagen de la propuesta
                                                </a>
                                            <?php endif; ?>
                                            
                                            <?php if (!empty($inscripcion['ruta_resena_obra'])): ?>
                                                <a href="<?= safe_output($inscripcion['ruta_resena_obra']) ?>" class="documento-link" target="_blank">
                                                    <i class="fas fa-file-alt me-1"></i> Reseña de la obra
                                                </a>
                                            <?php endif; ?>
                                            
                                            <?php if (!empty($inscripcion['ruta_documento_identidad'])): ?>
                                                <a href="<?= safe_output($inscripcion['ruta_documento_identidad']) ?>" class="documento-link" target="_blank">
                                                    <i class="fas fa-id-card me-1"></i> Documento de identidad
                                                </a>
                                            <?php endif; ?>
                                            
                                            <?php if (!empty($inscripcion['ruta_otros_documentos'])): ?>
                                                <a href="<?= safe_output($inscripcion['ruta_otros_documentos']) ?>" class="documento-link" target="_blank">
                                                    <i class="fas fa-file-archive me-1"></i> Otros documentos
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    
                                    <!-- Términos y condiciones -->
                                    <div class="seccion">
                                        <h4 class="seccion-titulo"><i class="fas fa-check-circle me-2"></i>Aceptación de Términos</h4>
                                        <div class="info-value">
                                            <i class="fas fa-<?= $inscripcion['aceptar_terminos'] ? 'check text-success' : 'times text-danger' ?> me-1"></i>
                                            <?= $inscripcion['aceptar_terminos'] ? 'Aceptó los términos y condiciones' : 'No aceptó los términos y condiciones' ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Columna secundaria -->
                        <div class="col-lg-4">
                            <!-- Panel de acciones -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-cogs me-2"></i>Acciones</h5>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <a href="editar_inscripcion.php?id=<?= $id_inscripcion ?>" class="btn btn-primary">
                                            <i class="fas fa-edit me-1"></i> Editar Inscripción
                                        </a>
                                        
                                        <?php if ($inscripcion['estado'] == 'Pendiente'): ?>
                                            <form action="cambiar_estado.php" method="post" class="mb-2">
                                                <input type="hidden" name="id" value="<?= $id_inscripcion ?>">
                                                <input type="hidden" name="estado" value="Aprobado">
                                                <button type="submit" class="btn btn-success w-100">
                                                    <i class="fas fa-check me-1"></i> Aprobar Propuesta
                                                </button>
                                            </form>
                                            <form action="cambiar_estado.php" method="post">
                                                <input type="hidden" name="id" value="<?= $id_inscripcion ?>">
                                                <input type="hidden" name="estado" value="Rechazado">
                                                <button type="submit" class="btn btn-danger w-100">
                                                    <i class="fas fa-times me-1"></i> Rechazar Propuesta
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <form action="cambiar_estado.php" method="post">
                                                <input type="hidden" name="id" value="<?= $id_inscripcion ?>">
                                                <input type="hidden" name="estado" value="Pendiente">
                                                <button type="submit" class="btn btn-warning w-100 text-white">
                                                    <i class="fas fa-undo me-1"></i> Volver a Pendiente
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Panel de observaciones -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-clipboard-list me-2"></i>Observaciones</h5>
                                </div>
                                <div class="card-body">
                                    <?php if (!empty($inscripcion['observaciones'])): ?>
                                        <div class="observaciones"><?= safe_output($inscripcion['observaciones']) ?></div>
                                    <?php else: ?>
                                        <p class="text-muted">No hay observaciones registradas</p>
                                    <?php endif; ?>
                                    
                                    <form action="agregar_observacion.php" method="post" class="mt-3">
                                        <input type="hidden" name="id" value="<?= $id_inscripcion ?>">
                                        <div class="mb-3">
                                            <label for="nueva_observacion" class="form-label">Agregar observación</label>
                                            <textarea class="form-control" id="nueva_observacion" name="observacion" rows="3" required></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-sm btn-primary">Guardar</button>
                                    </form>
                                </div>
                            </div>
                            
                            <!-- Panel de metadatos -->
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Información del Sistema</h5>
                                </div>
                                <div class="card-body">
                                    <div class="info-label">ID de inscripción</div>
                                    <div class="info-value"><?= $id_inscripcion ?></div>
                                    
                                    <div class="info-label">Fecha de creación</div>
                                    <div class="info-value"><?= $fecha_inscripcion ?></div>
                                    
                                    <div class="info-label">Última modificación</div>
                                    <div class="info-value"><?= $fecha_modificacion ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <footer class="page-footer">
            <p class="mb-0">Copyright © <?= date('Y') ?> Sistema de Festival. Todos los derechos reservados.</p>
        </footer>
    </div>
    
    <!-- JavaScript -->
    <script src="../assets/js/pace.min.js"></script>
    <script src="../assets/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/jquery.min.js"></script>
    <script src="../assets/plugins/simplebar/js/simplebar.min.js"></script>
    <script src="../assets/plugins/metismenu/js/metisMenu.min.js"></script>
    <script src="../assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
    <script src="../assets/js/app.js"></script>
</body>
</html>