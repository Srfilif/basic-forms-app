<?php
// Incluir archivo de conexión y verificar sesión si es necesario
require_once 'includes/auth.php';

$conn = conectarDB(); // <-- LLAMAS a tu función conectarDB()

// Consulta para obtener todas las inscripciones
$query = "SELECT * FROM inscripciones_festival ORDER BY fecha_inscripcion DESC";
$result = $conn->query($query);
?>

<!doctype html>
<html lang="es" class="semi-dark">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--favicon-->
    <link rel="icon" href="assets/images/favicon-32x32.png" type="image/png" />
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
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Theme Style CSS -->
    <link rel="stylesheet" href="assets/css/semi-dark.css" />
    <!-- Google Fonts -->
    <title>Administración de Inscripciones - Festival</title>
    <!-- Estilos personalizados -->
   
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
                <div class="page-breadcrumb d-flex align-items-center mb-4">
                    <div class="breadcrumb-title pe-3">Festival</div>
                    <div class="ps-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0 p-0">
                                <li class="breadcrumb-item"><a href="dashboard.php"><i class="bx bx-home-alt"></i></a></li>
                                <li class="breadcrumb-item active" aria-current="page">Administrar Inscripciones</li>
                            </ol>
                        </nav>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-4">
                                    <div class="fs-1 text-primary me-3"><i class="fas fa-ticket-alt"></i></div>
                                    <div>
                                        <h5 class="page-title mb-1">Administrar Inscripciones</h5>
                                        <p class="subtitle mb-0">Gestión de propuestas para el festival</p>
                                    </div>
                                </div>
                                
                                <!-- Stats Cards -->
                                <div class="row mb-4">
                                    <div class="col-md-4 mb-3">
                                        <div class="card bg-light h-100 mb-0">
                                            <div class="card-body p-3 text-center">
                                                <div class="d-flex align-items-center justify-content-center mb-2">
                                                    <i class="fas fa-hourglass-half fs-3 text-warning"></i>
                                                </div>
                                                <h3 class="mb-1 fw-bold">
                                                    <?php 
                                                        $pendientes = $conn->query("SELECT COUNT(*) as total FROM inscripciones_festival WHERE estado='Pendiente'")->fetch_assoc();
                                                        echo $pendientes['total'];
                                                    ?>
                                                </h3>
                                                <p class="mb-0 text-muted">Propuestas pendientes</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="card bg-light h-100 mb-0">
                                            <div class="card-body p-3 text-center">
                                                <div class="d-flex align-items-center justify-content-center mb-2">
                                                    <i class="fas fa-check-circle fs-3 text-success"></i>
                                                </div>
                                                <h3 class="mb-1 fw-bold">
                                                    <?php 
                                                        $aprobadas = $conn->query("SELECT COUNT(*) as total FROM inscripciones_festival WHERE estado='Aprobado'")->fetch_assoc();
                                                        echo $aprobadas['total'];
                                                    ?>
                                                </h3>
                                                <p class="mb-0 text-muted">Propuestas aprobadas</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="card bg-light h-100 mb-0">
                                            <div class="card-body p-3 text-center">
                                                <div class="d-flex align-items-center justify-content-center mb-2">
                                                    <i class="fas fa-times-circle fs-3 text-danger"></i>
                                                </div>
                                                <h3 class="mb-1 fw-bold">
                                                    <?php 
                                                        $rechazadas = $conn->query("SELECT COUNT(*) as total FROM inscripciones_festival WHERE estado='Rechazado'")->fetch_assoc();
                                                        echo $rechazadas['total'];
                                                    ?>
                                                </h3>
                                                <p class="mb-0 text-muted">Propuestas rechazadas</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Filtros y búsqueda -->
                                <div class="filtros mb-4">
                                    <form action="" method="get">
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label for="estado" class="form-label">Filtrar por estado:</label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-white"><i class="fas fa-filter"></i></span>
                                                    <select class="form-select" id="estado" name="estado">
                                                        <option value="">Todos</option>
                                                        <option value="Pendiente">Pendiente</option>
                                                        <option value="Aprobado">Aprobado</option>
                                                        <option value="Rechazado">Rechazado</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="fecha" class="form-label">Filtrar por fecha:</label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-white"><i class="fas fa-calendar"></i></span>
                                                    <input type="date" class="form-control" id="fecha" name="fecha">
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="busqueda" class="form-label">Buscar:</label>
                                                <div class="input-group">
                                                    <input type="text" class="form-control" id="busqueda" name="busqueda" placeholder="Nombre, título...">
                                                    <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-end mt-2">
                                            <button type="reset" class="btn btn-outline-secondary me-2">
                                                <i class="fas fa-redo-alt me-1"></i> Limpiar filtros
                                            </button>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-search me-1"></i> Buscar
                                            </button>
                                        </div>
                                    </form>
                                </div>

                                <!-- Listado de inscripciones -->
                                <?php if ($result->num_rows > 0): ?>
                                    <div class="row">
                                        <?php while ($inscripcion = $result->fetch_assoc()): ?>
                                            <div class="col-lg-6 col-xl-4 propuesta-card">
                                                <div class="card h-100">
                                                    <div class="card-header d-flex justify-content-between align-items-center">
                                                        <h5 class="mb-0 text-truncate" data-bs-toggle="tooltip" title="<?= htmlspecialchars($inscripcion['titulo_propuesta']) ?>">
                                                            <?= htmlspecialchars($inscripcion['titulo_propuesta']) ?>
                                                        </h5>
                                                        <span class="badge badge-estado 
                                                            <?= $inscripcion['estado'] == 'Pendiente' ? 'badge-pendiente' : 
                                                            ($inscripcion['estado'] == 'Aprobado' ? 'badge-aprobado' : 'badge-rechazado') ?>">
                                                            <?= htmlspecialchars($inscripcion['estado']) ?>
                                                        </span>
                                                    </div>
                                                    <div class="card-body propuesta-contenido">
                                                        <div class="mb-3">
                                                            <div class="d-flex align-items-center mb-2">
                                                                <i class="fas fa-user-circle fs-4 text-primary me-2"></i>
                                                                <h6 class="card-subtitle mb-0">
                                                                    <?= htmlspecialchars($inscripcion['nombre_proponente']) ?>
                                                                </h6>
                                                            </div>
                                                            <div class="ps-4 mb-1">
                                                                <p class="text-muted small mb-1">
                                                                    <i class="fas fa-id-card me-1"></i> <?= htmlspecialchars($inscripcion['documento_identidad']) ?>
                                                                </p>
                                                                <p class="text-muted small mb-1">
                                                                    <i class="fas fa-city me-1"></i> <?= htmlspecialchars($inscripcion['ciudad_origen']) ?>
                                                                </p>
                                                                <p class="text-muted small mb-0">
                                                                    <i class="fas fa-calendar-alt me-1"></i> <?= date('d/m/Y H:i', strtotime($inscripcion['fecha_inscripcion'])) ?>
                                                                </p>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="card bg-light p-3 mb-3">
                                                            <p class="propuesta-desc mb-0">
                                                                <?= nl2br(htmlspecialchars(substr($inscripcion['descripcion_propuesta'], 0, 150))) ?>...
                                                            </p>
                                                        </div>
                                                        
                                                        <div class="propuesta-documentos mb-3">
                                                            <h6 class="fw-bold mb-2"><i class="fas fa-file me-1"></i> Documentos adjuntos:</h6>
                                                            <div class="d-flex flex-wrap">
                                                                <a href="view_document.php?id=<?= $inscripcion['id'] ?>&tipo=propuesta_pdf" class="documento-link" target="_blank">
                                                                    <i class="fas fa-file-pdf me-1"></i> Propuesta
                                                                </a>
                                                                
                                                                <a href="view_document.php?id=<?= $inscripcion['id'] ?>&tipo=propuesta_jpg" class="documento-link" target="_blank">
                                                                    <i class="fas fa-file-image me-1"></i> Imagen
                                                                </a>
                                                                
                                                                <a href="view_document.php?id=<?= $inscripcion['id'] ?>&tipo=resena_obra" class="documento-link" target="_blank">
                                                                    <i class="fas fa-file-alt me-1"></i> Reseña
                                                                </a>
                                                                
                                                                <a href="view_document.php?id=<?= $inscripcion['id'] ?>&tipo=documento_identidad" class="documento-link" target="_blank">
                                                                    <i class="fas fa-id-card me-1"></i> Documento
                                                                </a>
                                                                
                                                                <?php if (!empty($inscripcion['ruta_otros_documentos'])): ?>
                                                                    <a href="view_document.php?id=<?= $inscripcion['id'] ?>&tipo=otros_documentos" class="documento-link" target="_blank">
                                                                        <i class="fas fa-file-archive me-1"></i> Otros
                                                                    </a>
                                                                <?php endif; ?>
                                                            </div>
                                                            
                                                            <!-- Opciones de descarga -->
                                                            <div class="mt-2">
                                                                <div class="dropdown">
                                                                    <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" id="dropdownDescargar<?= $inscripcion['id'] ?>" data-bs-toggle="dropdown" aria-expanded="false">
                                                                        <i class="fas fa-download me-1"></i> Descargar documentos
                                                                    </button>
                                                                    <ul class="dropdown-menu" aria-labelledby="dropdownDescargar<?= $inscripcion['id'] ?>">
                                                                        <li><a class="dropdown-item" href="view_document.php?id=<?= $inscripcion['id'] ?>&tipo=propuesta_pdf&accion=descargar">Propuesta PDF</a></li>
                                                                        <li><a class="dropdown-item" href="view_document.php?id=<?= $inscripcion['id'] ?>&tipo=propuesta_jpg&accion=descargar">Imagen</a></li>
                                                                        <li><a class="dropdown-item" href="view_document.php?id=<?= $inscripcion['id'] ?>&tipo=resena_obra&accion=descargar">Reseña</a></li>
                                                                        <li><a class="dropdown-item" href="view_document.php?id=<?= $inscripcion['id'] ?>&tipo=documento_identidad&accion=descargar">Documento de identidad</a></li>
                                                                        <?php if (!empty($inscripcion['ruta_otros_documentos'])): ?>
                                                                            <li><a class="dropdown-item" href="view_document.php?id=<?= $inscripcion['id'] ?>&tipo=otros_documentos&accion=descargar">Otros documentos</a></li>
                                                                        <?php endif; ?>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="d-flex flex-wrap mt-auto pt-3 border-top">
                                                            <a href="detalle_inscripcion.php?id=<?= $inscripcion['id'] ?>" class="btn btn-sm btn-primary btn-accion">
                                                                <i class="fas fa-eye me-1"></i> Ver detalles
                                                            </a>
                                                            <a href="editar_inscripcion.php?id=<?= $inscripcion['id'] ?>" class="btn btn-sm btn-secondary btn-accion">
                                                                <i class="fas fa-edit me-1"></i> Editar
                                                            </a>
                                                            <?php if ($inscripcion['estado'] == 'Pendiente'): ?>
                                                                <form action="cambiar_estado.php" method="post" class="d-inline">
                                                                    <input type="hidden" name="id" value="<?= $inscripcion['id'] ?>">
                                                                    <input type="hidden" name="estado" value="Aprobado">
                                                                    <button type="submit" class="btn btn-sm btn-success btn-accion">
                                                                        <i class="fas fa-check me-1"></i> Aprobar
                                                                    </button>
                                                                </form>
                                                                <form action="cambiar_estado.php" method="post" class="d-inline">
                                                                    <input type="hidden" name="id" value="<?= $inscripcion['id'] ?>">
                                                                    <input type="hidden" name="estado" value="Rechazado">
                                                                    <button type="submit" class="btn btn-sm btn-danger btn-accion">
                                                                        <i class="fas fa-times me-1"></i> Rechazar
                                                                    </button>
                                                                </form>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endwhile; ?>
                                    </div>
                                    
                                    <!-- Paginación -->
                                    <nav aria-label="Page navigation">
                                        <ul class="pagination">
                                            <li class="page-item disabled">
                                                <a class="page-link" href="#" tabindex="-1" aria-disabled="true">
                                                    <i class="fas fa-chevron-left"></i> Anterior
                                                </a>
                                            </li>
                                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                                            <li class="page-item">
                                                <a class="page-link" href="#">
                                                    Siguiente <i class="fas fa-chevron-right"></i>
                                                </a>
                                            </li>
                                        </ul>
                                    </nav>
                                <?php else: ?>
                                    <div class="empty-state">
                                        <i class="fas fa-inbox"></i>
                                        <h3>No hay inscripciones registradas</h3>
                                        <p>No se han encontrado propuestas para el festival en este momento.</p>
                                        <a href="nueva_inscripcion.php" class="btn btn-primary mt-3">
                                            <i class="fas fa-plus me-1"></i> Crear nueva inscripción
                                        </a>
                                    </div>
                                <?php endif; ?>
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
        
        <!--Start Back To Top Button-->
        <a href="javaScript:;" class="back-to-top"><i class='bx bxs-up-arrow-alt'></i></a>
        <!--End Back To Top Button-->
        
        <footer class="page-footer">
            <p class="mb-0">Copyright © 2025. Festival de Arte y Cultura.</p>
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