<?php
require_once 'includes/auth.php';
$conn = conectarDB(); // <-- LLAMAS a tu función conectarDB()

// Verificar permisos de administrador

// Obtener ID de la inscripción
$id_inscripcion = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_inscripcion <= 0) {
    header('Location: view_inscripciones.php');
    exit();
}

// Consulta para obtener los detalles de la inscripción
$query = "SELECT * FROM inscripciones_festival WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_inscripcion);
$stmt->execute();
$result = $stmt->get_result();
$inscripcion = $result->fetch_assoc();

if (!$inscripcion) {
    header('Location: view_inscripciones.php');
    exit();
}

// Formatear fecha
$fecha_inscripcion = date('d/m/Y H:i', strtotime($inscripcion['fecha_inscripcion']));
$fecha_modificacion = date('d/m/Y H:i', strtotime($inscripcion['fecha_modificacion']));
?>

<!doctype html>
<html lang="en" class="semi-dark">

<head>
	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!--favicon-->
	<link rel="icon" href="../assets/images/favicon-32x32.png" type="image/png" />
	<!--plugins-->
	<link href="assets/plugins/simplebar/css/simplebar.css" rel="stylesheet" />
	<link href="assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet" />
	<link href="assets/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet" />
	<!-- loader-->
	<link href="assets/css/pace.min.css" rel="stylesheet" />
	<script src="assets/js/pace.min.js"></script>
	<!-- Bootstrap CSS -->
	<link href="assets/css/bootstrap.min.css" rel="stylesheet">
	<link href="assets/css/bootstrap-extended.css" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
	<link href="assets/css/app.css" rel="stylesheet">
	<link href="assets/css/icons.css" rel="stylesheet">
	<!-- Theme Style CSS -->
	<link rel="stylesheet" href="assets/css/semi-dark.css" />
	<title>Rocker - Free Bootstrap 5 Admin Dashboard Template</title>
    <style>
        :root {
            --color-primario: #2c3e50;
            --color-secundario: #3498db;
            --color-acento: #e74c3c;
        }
        
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .header {
            background-color: var(--color-primario);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }
        
        .card-header {
            background-color: var(--color-primario);
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 1rem 1.25rem;
        }
        
        .badge-estado {
            padding: 0.5em 0.75em;
            font-size: 0.85em;
            font-weight: 600;
        }
        
        .badge-pendiente {
            background-color: #f39c12;
        }
        
        .badge-aprobado {
            background-color: #2ecc71;
        }
        
        .badge-rechazado {
            background-color: #e74c3c;
        }
        
        .documento-link {
            display: inline-block;
            margin-right: 15px;
            margin-bottom: 10px;
            color: var(--color-secundario);
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .documento-link:hover {
            color: var(--color-acento);
        }
        
        .info-label {
            font-weight: 600;
            color: var(--color-primario);
        }
        
        .info-value {
            margin-bottom: 15px;
            padding-left: 10px;
        }
        
        .seccion {
            margin-bottom: 30px;
        }
        
        .seccion-titulo {
            border-bottom: 2px solid var(--color-secundario);
            padding-bottom: 5px;
            margin-bottom: 15px;
            color: var(--color-primario);
        }
        
        .btn-volver {
            margin-right: 10px;
        }
        
        .observaciones {
            background-color: #f8f9fa;
            border-left: 4px solid var(--color-secundario);
            padding: 15px;
            border-radius: 0 5px 5px 0;
        }
    </style>
</head>

<body>
	<!--wrapper-->
	<div class="wrapper">
		<!--sidebar wrapper -->
		<?php include 'components/sidebar.php';?>
		<!--end sidebar wrapper -->
		<!--start header -->
		<?php include 'components/header.php';?>
		<!--end header -->
		<!--start page wrapper -->
		<div class="page-wrapper">
			<div class="page-content">
            <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <!-- Tarjeta de información principal -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="mb-0"><?= htmlspecialchars($inscripcion['titulo_propuesta']) ?></h3>
                        <span class="badge badge-estado 
                            <?= $inscripcion['estado'] == 'Pendiente' ? 'badge-pendiente' : 
                               ($inscripcion['estado'] == 'Aprobado' ? 'badge-aprobado' : 'badge-rechazado') ?>">
                            <?= htmlspecialchars($inscripcion['estado']) ?>
                        </span>
                    </div>
                    <div class="card-body">
                        <!-- Sección de información del proponente -->
                        <div class="seccion">
                            <h4 class="seccion-titulo"><i class="fas fa-user-tie me-2"></i>Información del Proponente</h4>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-label">Nombre completo:</div>
                                    <div class="info-value"><?= htmlspecialchars($inscripcion['nombre_proponente']) ?></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-label">Documento de identidad:</div>
                                    <div class="info-value"><?= htmlspecialchars($inscripcion['documento_identidad']) ?></div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-label">Teléfono:</div>
                                    <div class="info-value"><?= htmlspecialchars($inscripcion['telefono']) ?></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-label">Email:</div>
                                    <div class="info-value"><?= htmlspecialchars($inscripcion['email']) ?></div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-label">Ciudad de origen:</div>
                                    <div class="info-value"><?= htmlspecialchars($inscripcion['ciudad_origen']) ?></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-label">Fecha de inscripción:</div>
                                    <div class="info-value"><?= $fecha_inscripcion ?></div>
                                </div>
                            </div>
                        </div>

                        <!-- Sección de la propuesta -->
                        <div class="seccion">
                            <h4 class="seccion-titulo"><i class="fas fa-lightbulb me-2"></i>Detalles de la Propuesta</h4>
                            <div class="info-label">Descripción:</div>
                            <div class="info-value"><?= nl2br(htmlspecialchars($inscripcion['descripcion_propuesta'])) ?></div>
                            
                            <?php if (!empty($inscripcion['concepto_propuesta'])): ?>
                                <div class="info-label">Concepto adicional:</div>
                                <div class="info-value"><?= nl2br(htmlspecialchars($inscripcion['concepto_propuesta'])) ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Sección de documentos -->
                        <div class="seccion">
                            <h4 class="seccion-titulo"><i class="fas fa-paperclip me-2"></i>Documentos Adjuntos</h4>
                            <div>
                                <a href="<?= htmlspecialchars($inscripcion['ruta_propuesta_pdf']) ?>" class="documento-link" target="_blank">
                                    <i class="fas fa-file-pdf me-1"></i> Propuesta en PDF
                                </a>
                                <a href="<?= htmlspecialchars($inscripcion['ruta_propuesta_jpg']) ?>" class="documento-link" target="_blank">
                                    <i class="fas fa-file-image me-1"></i> Imagen de la propuesta
                                </a>
                                <a href="<?= htmlspecialchars($inscripcion['ruta_resena_obra']) ?>" class="documento-link" target="_blank">
                                    <i class="fas fa-file-alt me-1"></i> Reseña de la obra
                                </a>
                                <a href="<?= htmlspecialchars($inscripcion['ruta_documento_identidad']) ?>" class="documento-link" target="_blank">
                                    <i class="fas fa-id-card me-1"></i> Documento de identidad
                                </a>
                                <?php if (!empty($inscripcion['ruta_otros_documentos'])): ?>
                                    <a href="<?= htmlspecialchars($inscripcion['ruta_otros_documentos']) ?>" class="documento-link" target="_blank">
                                        <i class="fas fa-file-archive me-1"></i> Otros documentos
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Sección de términos -->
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

            <div class="col-lg-4">
                <!-- Panel de acciones -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-cogs me-2"></i>Acciones</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="trios_editar_inscripcion.php?id=<?= $inscripcion['id'] ?>" class="btn btn-primary">
                                <i class="fas fa-edit me-1"></i> Editar Inscripción
                            </a>
                            
                            <?php if ($inscripcion['estado'] == 'Pendiente'): ?>
                                <form action="cambiar_estado.php" method="post">
                                    <input type="hidden" name="id" value="<?= $inscripcion['id'] ?>">
                                    <input type="hidden" name="estado" value="Aprobado">
                                    <button type="submit" class="btn btn-success w-100 mb-2">
                                        <i class="fas fa-check me-1"></i> Aprobar Propuesta
                                    </button>
                                </form>
                                <form action="cambiar_estado.php" method="post">
                                    <input type="hidden" name="id" value="<?= $inscripcion['id'] ?>">
                                    <input type="hidden" name="estado" value="Rechazado">
                                    <button type="submit" class="btn btn-danger w-100">
                                        <i class="fas fa-times me-1"></i> Rechazar Propuesta
                                    </button>
                                </form>
                            <?php elseif ($inscripcion['estado'] == 'Aprobado'): ?>
                                <form action="cambiar_estado.php" method="post">
                                    <input type="hidden" name="id" value="<?= $inscripcion['id'] ?>">
                                    <input type="hidden" name="estado" value="Pendiente">
                                    <button type="submit" class="btn btn-warning w-100 text-white mb-2">
                                        <i class="fas fa-undo me-1"></i> Volver a Pendiente
                                    </button>
                                </form>
                            <?php else: ?>
                                <form action="cambiar_estado.php" method="post">
                                    <input type="hidden" name="id" value="<?= $inscripcion['id'] ?>">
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
                            <div class="observaciones">
                                <?= nl2br(htmlspecialchars($inscripcion['observaciones'])) ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">No hay observaciones registradas</p>
                        <?php endif; ?>
                        
                        <form action="agregar_observacion.php" method="post" class="mt-3">
                            <input type="hidden" name="id" value="<?= $inscripcion['id'] ?>">
                            <div class="mb-3">
                                <label for="nueva_observacion" class="form-label">Agregar observación:</label>
                                <textarea class="form-control" id="nueva_observacion" name="observacion" rows="3"></textarea>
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
                        <div class="info-label">ID de inscripción:</div>
                        <div class="info-value"><?= $inscripcion['id'] ?></div>
                        
                        <div class="info-label">Fecha de creación:</div>
                        <div class="info-value"><?= $fecha_inscripcion ?></div>
                        
                        <div class="info-label">Última modificación:</div>
                        <div class="info-value"><?= $fecha_modificacion ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
			</div>
		</div>
		<!--end page wrapper -->
		<!--start overlay-->
		<div class="overlay toggle-icon"></div>
		<!--end overlay-->
		<!--Start Back To Top Button--> <a href="javaScript:;" class="back-to-top"><i class='bx bxs-up-arrow-alt'></i></a>
		<!--End Back To Top Button-->
		<footer class="page-footer">
			<p class="mb-0">Copyright © 2021. All right reserved.</p>
		</footer>
	</div>
	<!--end wrapper-->
	
	<!-- Bootstrap JS -->
	<script src="../assets/js/bootstrap.bundle.min.js"></script>
	<!--plugins-->
	<script src="../assets/js/jquery.min.js"></script>
	<script src="../assets/plugins/simplebar/js/simplebar.min.js"></script>
	<script src="../assets/plugins/metismenu/js/metisMenu.min.js"></script>
	<script src="../assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
	<!--app JS-->
	<script src="../assets/js/app.js"></script>
</body>

</html>