<?php
require_once '../includes/database.php';
session_start();

// Obtener ID de la inscripción
$id_inscripcion = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_inscripcion <= 0) {
    header('Location: view_inscripciones.php');
    exit();
}

// Consulta para obtener los datos actuales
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

// Procesar el formulario de actualización
$errores = [];
$mensaje_exito = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validar y sanitizar los datos
    $nombre_proponente = trim($_POST['nombre_proponente'] ?? '');
    $documento_identidad = trim($_POST['documento_identidad'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $ciudad_origen = trim($_POST['ciudad_origen'] ?? '');
    $titulo_propuesta = trim($_POST['titulo_propuesta'] ?? '');
    $descripcion_propuesta = trim($_POST['descripcion_propuesta'] ?? '');
    $concepto_propuesta = trim($_POST['concepto_propuesta'] ?? '');
    $estado = trim($_POST['estado'] ?? '');
    $observaciones = trim($_POST['observaciones'] ?? '');
    $aceptar_terminos = isset($_POST['aceptar_terminos']) ? 1 : 0;

    // Validaciones básicas
    if (empty($nombre_proponente)) {
        $errores['nombre_proponente'] = 'El nombre del proponente es requerido';
    }
    
    if (empty($documento_identidad)) {
        $errores['documento_identidad'] = 'El documento de identidad es requerido';
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores['email'] = 'Ingrese un email válido';
    }
    
    if (empty($titulo_propuesta)) {
        $errores['titulo_propuesta'] = 'El título de la propuesta es requerido';
    }
    
    if (empty($descripcion_propuesta)) {
        $errores['descripcion_propuesta'] = 'La descripción de la propuesta es requerida';
    }

    // Si no hay errores, actualizar la base de datos
    if (empty($errores)) {
        $query_update = "UPDATE inscripciones_festival SET 
                        nombre_proponente = ?,
                        documento_identidad = ?,
                        telefono = ?,
                        email = ?,
                        ciudad_origen = ?,
                        titulo_propuesta = ?,
                        descripcion_propuesta = ?,
                        concepto_propuesta = ?,
                        estado = ?,
                        observaciones = ?,
                        aceptar_terminos = ?
                        WHERE id = ?";
        
        $stmt_update = $conn->prepare($query_update);
        $stmt_update->bind_param("ssssssssssii", 
            $nombre_proponente,
            $documento_identidad,
            $telefono,
            $email,
            $ciudad_origen,
            $titulo_propuesta,
            $descripcion_propuesta,
            $concepto_propuesta,
            $estado,
            $observaciones,
            $aceptar_terminos,
            $id_inscripcion
        );
        
        if ($stmt_update->execute()) {
            $mensaje_exito = 'La inscripción se ha actualizado correctamente';
            // Actualizar los datos mostrados
            $inscripcion = array_merge($inscripcion, [
                'nombre_proponente' => $nombre_proponente,
                'documento_identidad' => $documento_identidad,
                'telefono' => $telefono,
                'email' => $email,
                'ciudad_origen' => $ciudad_origen,
                'titulo_propuesta' => $titulo_propuesta,
                'descripcion_propuesta' => $descripcion_propuesta,
                'concepto_propuesta' => $concepto_propuesta,
                'estado' => $estado,
                'observaciones' => $observaciones,
                'aceptar_terminos' => $aceptar_terminos
            ]);
        } else {
            $errores['general'] = 'Error al actualizar la inscripción: ' . $conn->error;
        }
        
        $stmt_update->close();
    }
}

// Estados disponibles
$estados_disponibles = ['Pendiente', 'Aprobado', 'Rechazado'];

// Cerrar statement
$stmt->close();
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
    <!-- Theme Style CSS -->
    <link rel="stylesheet" href="../assets/css/semi-dark.css" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Editar Inscripción - Festival</title>
    
    <!-- Estilos adicionales -->
    <style>
        .file-preview img {
            max-width: 100%;
            max-height: 200px;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 5px;
        }
        
        .documento-link {
            display: inline-block;
            margin-right: 15px;
            margin-bottom: 10px;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .section-title {
            border-bottom: 2px solid #3461ff;
            padding-bottom: 0.5rem;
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
                                <li class="breadcrumb-item"><a href="view_inscripciones.php">Inscripciones</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Editar Inscripción</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="ms-auto">
                        <div class="btn-group">
                            <a href="detalle_inscripcion.php?id=<?= $id_inscripcion ?>" class="btn btn-outline-primary">
                                <i class="bx bx-arrow-back me-1"></i> Volver
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <h5 class="mb-0">Editar Inscripción</h5>
                                <p class="mb-0 text-secondary">ID: <?= $id_inscripcion ?> - <?= htmlspecialchars($inscripcion['titulo_propuesta']) ?></p>
                            </div>
                        </div>
                        <hr/>
                        
                        <?php if (!empty($mensaje_exito)): ?>
                            <div class="alert border-0 border-start border-5 border-success alert-dismissible fade show py-2">
                                <div class="d-flex align-items-center">
                                    <div class="font-35 text-success"><i class="bx bx-check-circle"></i></div>
                                    <div class="ms-3">
                                        <h6 class="mb-0 text-success">¡Éxito!</h6>
                                        <div><?= $mensaje_exito ?></div>
                                    </div>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (isset($errores['general'])): ?>
                            <div class="alert border-0 border-start border-5 border-danger alert-dismissible fade show py-2">
                                <div class="d-flex align-items-center">
                                    <div class="font-35 text-danger"><i class="bx bx-x-circle"></i></div>
                                    <div class="ms-3">
                                        <h6 class="mb-0 text-danger">Error</h6>
                                        <div><?= $errores['general'] ?></div>
                                    </div>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form action="editar_inscripcion.php?id=<?= $id_inscripcion ?>" method="post" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-lg-8">
                                    <!-- Información del proponente -->
                                    <div class="card border-top border-0 border-4 border-primary mb-4">
                                        <div class="card-body">
                                            <div class="card-title d-flex align-items-center">
                                                <div><i class="bx bx-user-circle me-1 font-22 text-primary"></i></div>
                                                <h5 class="mb-0 text-primary">Información del Proponente</h5>
                                            </div>
                                            <hr>
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label for="nombre_proponente" class="form-label">Nombre completo *</label>
                                                    <input type="text" class="form-control <?= isset($errores['nombre_proponente']) ? 'is-invalid' : '' ?>" 
                                                           id="nombre_proponente" name="nombre_proponente" 
                                                           value="<?= htmlspecialchars($inscripcion['nombre_proponente']) ?>" required>
                                                    <?php if (isset($errores['nombre_proponente'])): ?>
                                                        <div class="invalid-feedback"><?= $errores['nombre_proponente'] ?></div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="documento_identidad" class="form-label">Documento de identidad *</label>
                                                    <input type="text" class="form-control <?= isset($errores['documento_identidad']) ? 'is-invalid' : '' ?>" 
                                                           id="documento_identidad" name="documento_identidad" 
                                                           value="<?= htmlspecialchars($inscripcion['documento_identidad']) ?>" required>
                                                    <?php if (isset($errores['documento_identidad'])): ?>
                                                        <div class="invalid-feedback"><?= $errores['documento_identidad'] ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label for="telefono" class="form-label">Teléfono *</label>
                                                    <input type="text" class="form-control" id="telefono" name="telefono" 
                                                           value="<?= htmlspecialchars($inscripcion['telefono']) ?>" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="email" class="form-label">Email *</label>
                                                    <input type="email" class="form-control <?= isset($errores['email']) ? 'is-invalid' : '' ?>" 
                                                           id="email" name="email" 
                                                           value="<?= htmlspecialchars($inscripcion['email']) ?>" required>
                                                    <?php if (isset($errores['email'])): ?>
                                                        <div class="invalid-feedback"><?= $errores['email'] ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label for="ciudad_origen" class="form-label">Ciudad de origen *</label>
                                                <input type="text" class="form-control" id="ciudad_origen" name="ciudad_origen" 
                                                       value="<?= htmlspecialchars($inscripcion['ciudad_origen']) ?>" required>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Detalles de la propuesta -->
                                    <div class="card border-top border-0 border-4 border-info mb-4">
                                        <div class="card-body">
                                            <div class="card-title d-flex align-items-center">
                                                <div><i class="bx bx-bulb me-1 font-22 text-info"></i></div>
                                                <h5 class="mb-0 text-info">Detalles de la Propuesta</h5>
                                            </div>
                                            <hr>
                                            <div class="mb-3">
                                                <label for="titulo_propuesta" class="form-label">Título de la propuesta *</label>
                                                <input type="text" class="form-control <?= isset($errores['titulo_propuesta']) ? 'is-invalid' : '' ?>" 
                                                       id="titulo_propuesta" name="titulo_propuesta" 
                                                       value="<?= htmlspecialchars($inscripcion['titulo_propuesta']) ?>" required>
                                                <?php if (isset($errores['titulo_propuesta'])): ?>
                                                    <div class="invalid-feedback"><?= $errores['titulo_propuesta'] ?></div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="mb-3">
                                                <label for="descripcion_propuesta" class="form-label">Descripción *</label>
                                                <textarea class="form-control <?= isset($errores['descripcion_propuesta']) ? 'is-invalid' : '' ?>" 
                                                          id="descripcion_propuesta" name="descripcion_propuesta" 
                                                          rows="5" required><?= htmlspecialchars($inscripcion['descripcion_propuesta']) ?></textarea>
                                                <?php if (isset($errores['descripcion_propuesta'])): ?>
                                                    <div class="invalid-feedback"><?= $errores['descripcion_propuesta'] ?></div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="mb-3">
                                                <label for="concepto_propuesta" class="form-label">Concepto adicional</label>
                                                <textarea class="form-control" id="concepto_propuesta" name="concepto_propuesta" 
                                                          rows="3"><?= htmlspecialchars($inscripcion['concepto_propuesta']) ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <!-- Estado y configuración -->
                                    <div class="card border-top border-0 border-4 border-warning mb-4">
                                        <div class="card-body">
                                            <div class="card-title d-flex align-items-center">
                                                <div><i class="bx bx-cog me-1 font-22 text-warning"></i></div>
                                                <h5 class="mb-0 text-warning">Configuración</h5>
                                            </div>
                                            <hr>
                                            <div class="mb-3">
                                                <label for="estado" class="form-label">Estado *</label>
                                                <select class="form-select" id="estado" name="estado" required>
                                                    <?php foreach ($estados_disponibles as $estado): ?>
                                                        <option value="<?= $estado ?>" <?= $inscripcion['estado'] == $estado ? 'selected' : '' ?>>
                                                            <?= $estado ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label for="observaciones" class="form-label">Observaciones</label>
                                                <textarea class="form-control" id="observaciones" name="observaciones" 
                                                          rows="3"><?= htmlspecialchars($inscripcion['observaciones']) ?></textarea>
                                            </div>
                                            
                                            <div class="mb-3 form-check">
                                                <input type="checkbox" class="form-check-input" id="aceptar_terminos" 
                                                       name="aceptar_terminos" value="1" <?= $inscripcion['aceptar_terminos'] ? 'checked' : '' ?>>
                                                <label class="form-check-label" for="aceptar_terminos">Aceptó términos y condiciones</label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Documentos adjuntos -->
                                    <div class="card border-top border-0 border-4 border-danger">
                                        <div class="card-body">
                                            <div class="card-title d-flex align-items-center">
                                                <div><i class="bx bx-file me-1 font-22 text-danger"></i></div>
                                                <h5 class="mb-0 text-danger">Documentos Adjuntos</h5>
                                            </div>
                                            <hr>
                                            <h6 class="section-title">Documentos actuales</h6>
                                            <div class="mb-3">
                                                <a href="<?= htmlspecialchars($inscripcion['ruta_propuesta_pdf']) ?>" class="documento-link text-primary" target="_blank">
                                                    <i class="bx bxs-file-pdf me-1"></i> Propuesta PDF
                                                </a>
                                                <a href="<?= htmlspecialchars($inscripcion['ruta_propuesta_jpg']) ?>" class="documento-link text-primary" target="_blank">
                                                    <i class="bx bxs-file-image me-1"></i> Imagen
                                                </a>
                                                <a href="<?= htmlspecialchars($inscripcion['ruta_resena_obra']) ?>" class="documento-link text-primary" target="_blank">
                                                    <i class="bx bxs-file me-1"></i> Reseña
                                                </a>
                                                <a href="<?= htmlspecialchars($inscripcion['ruta_documento_identidad']) ?>" class="documento-link text-primary" target="_blank">
                                                    <i class="bx bxs-id-card me-1"></i> Documento ID
                                                </a>
                                                <?php if (!empty($inscripcion['ruta_otros_documentos'])): ?>
                                                    <a href="<?= htmlspecialchars($inscripcion['ruta_otros_documentos']) ?>" class="documento-link text-primary" target="_blank">
                                                        <i class="bx bxs-file-archive me-1"></i> Otros
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                            
                                            <h6 class="section-title mt-4">Reemplazar documentos</h6>
                                            <div class="mb-3">
                                                <label for="propuesta_pdf" class="form-label">Nueva propuesta (PDF)</label>
                                                <input type="file" class="form-control" id="propuesta_pdf" name="propuesta_pdf" accept=".pdf">
                                            </div>
                                            <div class="mb-3">
                                                <label for="propuesta_jpg" class="form-label">Nueva imagen (JPG/PNG)</label>
                                                <input type="file" class="form-control" id="propuesta_jpg" name="propuesta_jpg" accept="image/*">
                                            </div>
                                            <div class="mb-3">
                                                <label for="resena_obra" class="form-label">Nueva reseña</label>
                                                <input type="file" class="form-control" id="resena_obra" name="resena_obra" accept=".pdf,.doc,.docx">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <a href="detalle_inscripcion.php?id=<?= $id_inscripcion ?>" class="btn btn-outline-secondary px-4">
                                            <i class="bx bx-x-circle me-1"></i> Cancelar
                                        </a>
                                        <button type="submit" class="btn btn-primary px-4">
                                            <i class="bx bx-save me-1"></i> Guardar Cambios
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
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
            <p class="mb-0">Copyright © 2023. Todos los derechos reservados.</p>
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
    
    <!-- Script personalizado para previsualización de imágenes -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Previsualización de imágenes seleccionadas
            document.getElementById('propuesta_jpg').addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        const previewContainer = document.createElement('div');
                        previewContainer.className = 'file-preview';
                        previewContainer.innerHTML = `<img src="${event.target.result}" alt="Preview" class="img-thumbnail mt-2">`;
                        
                        const existingPreview = e.target.nextElementSibling;
                        if (existingPreview && existingPreview.classList.contains('file-preview')) {
                            existingPreview.remove();
                        }
                        
                        e.target.parentNode.appendChild(previewContainer);
                    };
                    reader.readAsDataURL(file);
                }
            });
        });
    </script>
</body>
</html>
<?php
// Cerrar conexión
$conn->close();
?>