<?php
// Incluir archivo de conexión y verificar sesión si es necesario
require_once '../includes/database.php';
session_start();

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
    <link rel="icon" href="../assets/images/favicon-32x32.png" type="image/png" />
    <!--plugins-->
    <link href="../assets/plugins/simplebar/css/simplebar.css" rel="stylesheet" />
    <link href="../assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet" />
    <link href="../assets/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet" />
    <!-- loader-->
    <link href="../assets/css/pace.min.css" rel="stylesheet" />
    <script src="../assets/js/pace.min.js"></script>
    <!-- Bootstrap CSS -->
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/bootstrap-extended.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link href="../assets/css/app.css" rel="stylesheet">
    <link href="../assets/css/icons.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Theme Style CSS -->
    <link rel="stylesheet" href="../assets/css/semi-dark.css" />
    <title>Administración de Inscripciones - Festival</title>
    <!-- Estilos personalizados -->
    <style>
        :root {
            --color-primario: #2c3e50;
            --color-secundario: #3498db;
            --color-acento: #e74c3c;
        }
        
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 20px;
            background-color: #fff;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .card-header {
            background-color: var(--color-primario);
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 1rem 1.25rem;
            border-bottom: 0;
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
        
        .btn-accion {
            margin-right: 5px;
            margin-bottom: 5px;
        }
        
        .filtros {
            background-color: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
        }
        
        .documento-link {
            display: inline-block;
            margin-right: 10px;
            margin-bottom: 10px;
            color: var(--color-secundario);
        }
        
        .documento-link:hover {
            color: var(--color-acento);
        }
        
        .pagination {
            justify-content: center;
            margin-top: 20px;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #7f8c8d;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: #bdc3c7;
        }
        
        .page-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--color-primario);
        }
        
        .subtitle {
            color: #6c757d;
            margin-bottom: 1.5rem;
        }
    </style>
</head>

<body>
    <!--wrapper-->
    <div class="wrapper">
        <!--sidebar wrapper -->
        <?php include '../components/sidebar.php';?>
        <!--end sidebar wrapper -->
        
        <!--start header -->
        <?php include '../components/header.php';?>
        <!--end header -->
        
        <!--start page wrapper -->
        <div class="page-wrapper">
            <div class="page-content">
                <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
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
                                <h5 class="page-title"><i class="fas fa-ticket-alt me-2"></i>Administrar Inscripciones</h5>
                                <p class="subtitle">Gestión de propuestas para el festival</p>
                                
                                <!-- Filtros y búsqueda -->
                                <div class="filtros mb-4">
                                    <form action="" method="get">
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label for="estado" class="form-label">Filtrar por estado:</label>
                                                <select class="form-select" id="estado" name="estado">
                                                    <option value="">Todos</option>
                                                    <option value="Pendiente">Pendiente</option>
                                                    <option value="Aprobado">Aprobado</option>
                                                    <option value="Rechazado">Rechazado</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="fecha" class="form-label">Filtrar por fecha:</label>
                                                <input type="date" class="form-control" id="fecha" name="fecha">
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="busqueda" class="form-label">Buscar:</label>
                                                <div class="input-group">
                                                    <input type="text" class="form-control" id="busqueda" name="busqueda" placeholder="Nombre, título...">
                                                    <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <!-- Listado de inscripciones -->
                                <?php if ($result->num_rows > 0): ?>
                                    <div class="row">
                                        <?php while ($inscripcion = $result->fetch_assoc()): ?>
                                            <div class="col-lg-6 col-xl-4">
                                                <div class="card">
                                                    <div class="card-header d-flex justify-content-between align-items-center">
                                                        <h5 class="mb-0"><?= htmlspecialchars($inscripcion['titulo_propuesta']) ?></h5>
                                                        <span class="badge badge-estado 
                                                            <?= $inscripcion['estado'] == 'Pendiente' ? 'badge-pendiente' : 
                                                            ($inscripcion['estado'] == 'Aprobado' ? 'badge-aprobado' : 'badge-rechazado') ?>">
                                                            <?= htmlspecialchars($inscripcion['estado']) ?>
                                                        </span>
                                                    </div>
                                                    <div class="card-body">
                                                        <h6 class="card-subtitle mb-2 text-muted">
                                                            <i class="fas fa-user me-1"></i> <?= htmlspecialchars($inscripcion['nombre_proponente']) ?>
                                                        </h6>
                                                        <p class="card-text text-muted small mb-2">
                                                            <i class="fas fa-id-card me-1"></i> <?= htmlspecialchars($inscripcion['documento_identidad']) ?>
                                                        </p>
                                                        <p class="card-text text-muted small mb-2">
                                                            <i class="fas fa-city me-1"></i> <?= htmlspecialchars($inscripcion['ciudad_origen']) ?>
                                                        </p>
                                                        <p class="card-text text-muted small mb-3">
                                                            <i class="fas fa-calendar me-1"></i> <?= date('d/m/Y H:i', strtotime($inscripcion['fecha_inscripcion'])) ?>
                                                        </p>
                                                        
                                                        <p class="card-text mb-3">
                                                            <?= nl2br(htmlspecialchars(substr($inscripcion['descripcion_propuesta'], 0, 150))) ?>...
                                                        </p>
                                                        
                                                        <div class="mb-3">
    <h6 class="fw-bold">Documentos adjuntos:</h6>
    <div>
        <a href="view_document.php?id=<?= $inscripcion['id'] ?>&tipo=propuesta_pdf" class="documento-link" target="_blank">
            <i class="fas fa-file-pdf me-1"></i> Propuesta PDF
        </a>
        
        <a href="view_document.php?id=<?= $inscripcion['id'] ?>&tipo=propuesta_jpg" class="documento-link" target="_blank">
            <i class="fas fa-file-image me-1"></i> Imagen
        </a>
        
        <a href="view_document.php?id=<?= $inscripcion['id'] ?>&tipo=resena_obra" class="documento-link" target="_blank">
            <i class="fas fa-file-alt me-1"></i> Reseña
        </a>
        
        <a href="view_document.php?id=<?= $inscripcion['id'] ?>&tipo=documento_identidad" class="documento-link" target="_blank">
            <i class="fas fa-id-card me-1"></i> Documento de identidad
        </a>
        
        <?php if (!empty($inscripcion['ruta_otros_documentos'])): ?>
            <a href="view_document.php?id=<?= $inscripcion['id'] ?>&tipo=otros_documentos" class="documento-link" target="_blank">
                <i class="fas fa-file-archive me-1"></i> Otros documentos
            </a>
        <?php endif; ?>
        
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
</div>
                                                        
                                                        <div class="d-flex flex-wrap">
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
                                                <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Anterior</a>
                                            </li>
                                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                                            <li class="page-item">
                                                <a class="page-link" href="#">Siguiente</a>
                                            </li>
                                        </ul>
                                    </nav>
                                <?php else: ?>
                                    <div class="empty-state">
                                        <i class="fas fa-inbox"></i>
                                        <h3>No hay inscripciones registradas</h3>
                                        <p>No se han encontrado propuestas para el festival.</p>
                                        <a href="#" class="btn btn-primary mt-3"><i class="fas fa-plus me-1"></i> Crear nueva inscripción</a>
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
    
    <!-- Scripts personalizados -->
    <script>
        // Funcionalidad para los filtros
        document.addEventListener('DOMContentLoaded', function() {
            // Ejemplo de funcionalidad para cambiar estado
            document.querySelectorAll('.btn-accion').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    if (this.classList.contains('btn-danger')) {
                        if (!confirm('¿Estás seguro de rechazar esta propuesta?')) {
                            e.preventDefault();
                        }
                    }
                });
            });
            
            // Activar tooltips de Bootstrap
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });
        });
    </script>
</body>
</html>
<?php
// Cerrar conexión
$conn->close();
?>