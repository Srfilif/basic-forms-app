<?php
// Incluir archivo de conexión y verificar sesión si es necesario
require_once 'includes/auth.php';

$conn = conectarDB();

// Inicializar variables de filtrado
$where_conditions = array();
$params = array();
$param_types = "";

// Procesar filtros si se envían
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Filtro por estado
    if (!empty($_GET['estado'])) {
        $where_conditions[] = "estado = ?";
        $params[] = $_GET['estado'];
        $param_types .= "s";
    }
    
    // Filtro por fecha
    if (!empty($_GET['fecha'])) {
        $where_conditions[] = "DATE(fecha_inscripcion) = ?";
        $params[] = $_GET['fecha'];
        $param_types .= "s";
    }
    
    // Filtro por búsqueda (nombre o título)
    if (!empty($_GET['busqueda'])) {
        $termino = "%" . $_GET['busqueda'] . "%";
        $where_conditions[] = "(nombre_proponente LIKE ? OR titulo_propuesta LIKE ?)";
        $params[] = $termino;
        $params[] = $termino;
        $param_types .= "ss";
    }
}

// Construir la consulta SQL con los filtros
$query = "SELECT * FROM inscripciones_festival";
if (!empty($where_conditions)) {
    $query .= " WHERE " . implode(" AND ", $where_conditions);
}
$query .= " ORDER BY fecha_inscripcion DESC";

// Preparar y ejecutar la consulta
$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($param_types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Consultas para los contadores de estadísticas
$pendientes = $conn->query("SELECT COUNT(*) as total FROM inscripciones_festival WHERE estado='Pendiente'")->fetch_assoc();
$aprobadas = $conn->query("SELECT COUNT(*) as total FROM inscripciones_festival WHERE estado='Aprobado'")->fetch_assoc();
$rechazadas = $conn->query("SELECT COUNT(*) as total FROM inscripciones_festival WHERE estado='Rechazado'")->fetch_assoc();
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
    <!-- Estilos personalizados -->
    <style>
        .badge-pendiente {
            background-color: #FFC107;
            color: #000;
        }
        .badge-aprobado {
            background-color: #198754;
            color: #fff;
        }
        .badge-rechazado {
            background-color: #DC3545;
            color: #fff;
        }
        .documento-link {
            display: inline-block;
            margin-right: 10px;
            margin-bottom: 8px;
            padding: 4px 10px;
            border-radius: 4px;
            background-color: #f8f9fa;
            color: #495057;
            text-decoration: none;
            font-size: 0.85rem;
            transition: all 0.2s;
        }
        .documento-link:hover {
            background-color: #e9ecef;
            color: #0d6efd;
        }
        .propuesta-card {
            margin-bottom: 20px;
        }
        .btn-accion {
            margin-right: 5px;
            margin-bottom: 5px;
        }
        .empty-state {
            text-align: center;
            padding: 50px 20px;
        }
        .empty-state i {
            font-size: 5rem;
            color: #dee2e6;
            margin-bottom: 20px;
        }
        .propuesta-desc {
            font-size: 0.9rem;
            line-height: 1.5;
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
                                        <div class="card bg-warning bg-opacity-10 h-100 mb-0 border-0">
                                            <div class="card-body p-3 text-center">
                                                <div class="d-flex align-items-center justify-content-center mb-2">
                                                    <i class="fas fa-hourglass-half fs-3 text-warning"></i>
                                                </div>
                                                <h3 class="mb-1 fw-bold">
                                                    <?= $pendientes['total'] ?>
                                                </h3>
                                                <p class="mb-0 text-muted">Propuestas pendientes</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="card bg-success bg-opacity-10 h-100 mb-0 border-0">
                                            <div class="card-body p-3 text-center">
                                                <div class="d-flex align-items-center justify-content-center mb-2">
                                                    <i class="fas fa-check-circle fs-3 text-success"></i>
                                                </div>
                                                <h3 class="mb-1 fw-bold">
                                                    <?= $aprobadas['total'] ?>
                                                </h3>
                                                <p class="mb-0 text-muted">Propuestas aprobadas</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="card bg-danger bg-opacity-10 h-100 mb-0 border-0">
                                            <div class="card-body p-3 text-center">
                                                <div class="d-flex align-items-center justify-content-center mb-2">
                                                    <i class="fas fa-times-circle fs-3 text-danger"></i>
                                                </div>
                                                <h3 class="mb-1 fw-bold">
                                                    <?= $rechazadas['total'] ?>
                                                </h3>
                                                <p class="mb-0 text-muted">Propuestas rechazadas</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Filtros y búsqueda -->
                                <div class="filtros mb-4">
                                    <form action="" method="get" id="formFiltros">
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label for="estado" class="form-label">Filtrar por estado:</label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-white"><i class="fas fa-filter"></i></span>
                                                    <select class="form-select" id="estado" name="estado">
                                                        <option value="">Todos</option>
                                                        <option value="Pendiente" <?= isset($_GET['estado']) && $_GET['estado'] == 'Pendiente' ? 'selected' : '' ?>>Pendiente</option>
                                                        <option value="Aprobado" <?= isset($_GET['estado']) && $_GET['estado'] == 'Aprobado' ? 'selected' : '' ?>>Aprobado</option>
                                                        <option value="Rechazado" <?= isset($_GET['estado']) && $_GET['estado'] == 'Rechazado' ? 'selected' : '' ?>>Rechazado</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="fecha" class="form-label">Filtrar por fecha:</label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-white"><i class="fas fa-calendar"></i></span>
                                                    <input type="date" class="form-control" id="fecha" name="fecha" value="<?= isset($_GET['fecha']) ? $_GET['fecha'] : '' ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="busqueda" class="form-label">Buscar:</label>
                                                <div class="input-group">
                                                    <input type="text" class="form-control" id="busqueda" name="busqueda" placeholder="Nombre, título..." value="<?= isset($_GET['busqueda']) ? htmlspecialchars($_GET['busqueda']) : '' ?>">
                                                    <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-end mt-2">
                                            <button type="button" class="btn btn-outline-secondary me-2" id="btnLimpiarFiltros">
                                                <i class="fas fa-redo-alt me-1"></i> Limpiar filtros
                                            </button>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-search me-1"></i> Buscar
                                            </button>
                                        </div>
                                    </form>
                                </div>

                                <!-- Mostrar filtros activos -->
                                <?php if(isset($_GET['estado']) || isset($_GET['fecha']) || isset($_GET['busqueda'])): ?>
                                <div class="alert alert-info d-flex align-items-center mb-4" role="alert">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <div>
                                        Mostrando resultados filtrados 
                                        <?php 
                                        $filtros_texto = [];
                                        if(!empty($_GET['estado'])) $filtros_texto[] = "Estado: <strong>" . htmlspecialchars($_GET['estado']) . "</strong>";
                                        if(!empty($_GET['fecha'])) $filtros_texto[] = "Fecha: <strong>" . htmlspecialchars($_GET['fecha']) . "</strong>";
                                        if(!empty($_GET['busqueda'])) $filtros_texto[] = "Búsqueda: <strong>" . htmlspecialchars($_GET['busqueda']) . "</strong>";
                                        echo implode(" | ", $filtros_texto);
                                        ?>
                                        <a href="administrar_inscripciones.php" class="ms-2 text-decoration-none">
                                            <i class="fas fa-times-circle"></i> Quitar filtros
                                        </a>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <!-- Listado de inscripciones -->
                                <?php if ($result->num_rows > 0): ?>
                                    <div class="row">
                                        <?php while ($inscripcion = $result->fetch_assoc()): ?>
                                            <div class="col-lg-6 col-xl-4 propuesta-card">
                                                <div class="card h-100 border-0 shadow-sm">
                                                    <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                                                        <h5 class="mb-0 text-truncate" data-bs-toggle="tooltip" title="<?= htmlspecialchars($inscripcion['titulo_propuesta']) ?>">
                                                            <?= htmlspecialchars($inscripcion['titulo_propuesta']) ?>
                                                        </h5>
                                                        <span class="badge rounded-pill 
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
                                                            <a href="trios_detalle_inscripcion.php?id=<?= $inscripcion['id'] ?>" class="btn btn-sm btn-primary btn-accion">
                                                                <i class="fas fa-eye me-1"></i> Ver detalles
                                                            </a>
                                                            <!--
                                                            <a href="editar_inscripcion.php?id=<?= $inscripcion['id'] ?>" class="btn btn-sm btn-secondary btn-accion">
                                                                <i class="fas fa-edit me-1"></i> Editar
                                                            </a>-->
                                                            <?php if ($inscripcion['estado'] == 'Pendiente'): ?>
                                                                <button type="button" class="btn btn-sm btn-success btn-accion btn-aprobar" data-id="<?= $inscripcion['id'] ?>">
                                                                    <i class="fas fa-check me-1"></i> Aprobar
                                                                </button>
                                                                <button type="button" class="btn btn-sm btn-danger btn-accion btn-rechazar" data-id="<?= $inscripcion['id'] ?>">
                                                                    <i class="fas fa-times me-1"></i> Rechazar
                                                                </button>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endwhile; ?>
                                    </div>
                                    
                                    <!-- Paginación -->
                                    <nav aria-label="Page navigation" class="mt-4">
                                        <ul class="pagination justify-content-center">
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
                                        <p>No se han encontrado propuestas para el festival que coincidan con los criterios de búsqueda.</p>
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
        
        <!-- Modal de confirmación para Aprobar/Rechazar -->
        <div class="modal fade" id="modalConfirmacion" tabindex="-1" aria-labelledby="modalConfirmacionLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalConfirmacionLabel">Confirmar acción</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p id="modalMensaje">¿Está seguro que desea cambiar el estado de esta propuesta?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <form id="formCambiarEstado" action="cambiar_estado.php" method="post">
                            <input type="hidden" name="id" id="inscripcionId">
                            <input type="hidden" name="estado" id="nuevoEstado">
                            <button type="submit" class="btn" id="btnConfirmar">Confirmar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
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
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <!--plugins-->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
    <script src="assets/plugins/metismenu/js/metisMenu.min.js"></script>
    <script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
    <!--app JS-->
    <script src="assets/js/app.js"></script>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Inicializar tooltips de Bootstrap
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
        
        // Botón limpiar filtros
        document.getElementById('btnLimpiarFiltros').addEventListener('click', function() {
            document.getElementById('estado').value = '';
            document.getElementById('fecha').value = '';
            document.getElementById('busqueda').value = '';
            document.getElementById('formFiltros').submit();
        });
        
        // Modal de confirmación para aprobar/rechazar
        const modal = new bootstrap.Modal(document.getElementById('modalConfirmacion'));
        
        // Manejar botón aprobar
        document.querySelectorAll('.btn-aprobar').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('inscripcionId').value = this.getAttribute('data-id');
                document.getElementById('nuevoEstado').value = 'Aprobado';
                document.getElementById('modalMensaje').textContent = '¿Está seguro que desea aprobar esta propuesta?';
                document.getElementById('btnConfirmar').className = 'btn btn-success';
                modal.show();
            });
        });
        
        // Manejar botón rechazar
        document.querySelectorAll('.btn-rechazar').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('inscripcionId').value = this.getAttribute('data-id');
                document.getElementById('nuevoEstado').value = 'Rechazado';
                document.getElementById('modalMensaje').textContent = '¿Está seguro que desea rechazar esta propuesta?';
                document.getElementById('btnConfirmar').className = 'btn btn-danger';
                modal.show();
            });
        });
    });
    </script>
</body>
</html>