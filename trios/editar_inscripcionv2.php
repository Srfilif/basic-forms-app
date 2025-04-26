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
        $stmt_update->bind_param(
            "ssssssssssii",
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
    <title>Rocker - Free Bootstrap 5 Admin Dashboard Template</title>
</head>

<body>
    <!--wrapper-->
    <div class="wrapper">
        <!--sidebar wrapper -->
        <?php include '../components/sidebar.php'; ?>
        <!--end sidebar wrapper -->
        <!--start header -->
        <?php include '../components/header.php'; ?>
        <!--end header -->
        <!--start page wrapper -->
        <div class="page-wrapper">
            <div class="page-content">
                <div class="container">
                    <?php if (!empty($mensaje_exito)): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i><?= $mensaje_exito ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($errores['general'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i><?= $errores['general'] ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form action="editar_inscripcion.php?id=<?= $id_inscripcion ?>" method="post" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-lg-8">
                                <!-- Información del proponente -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="mb-0"><i class="fas fa-user-tie me-2"></i>Información del Proponente</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-section">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label for="nombre_proponente" class="form-label">Nombre completo *</label>
                                                    <input type="text" class="form-control <?= isset($errores['nombre_proponente']) ? 'is-invalid' : '' ?>"
                                                        id="nombre_proponente" name="nombre_proponente"
                                                        value="<?= htmlspecialchars($inscripcion['nombre_proponente']) ?>" required>
                                                    <?php if (isset($errores['nombre_proponente'])): ?>
                                                        <div class="invalid-feedback"><?= $errores['nombre_proponente'] ?></div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label for="documento_identidad" class="form-label">Documento de identidad *</label>
                                                    <input type="text" class="form-control <?= isset($errores['documento_identidad']) ? 'is-invalid' : '' ?>"
                                                        id="documento_identidad" name="documento_identidad"
                                                        value="<?= htmlspecialchars($inscripcion['documento_identidad']) ?>" required>
                                                    <?php if (isset($errores['documento_identidad'])): ?>
                                                        <div class="invalid-feedback"><?= $errores['documento_identidad'] ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label for="telefono" class="form-label">Teléfono *</label>
                                                    <input type="text" class="form-control" id="telefono" name="telefono"
                                                        value="<?= htmlspecialchars($inscripcion['telefono']) ?>" required>
                                                </div>
                                                <div class="col-md-6 mb-3">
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
                                </div>

                                <!-- Detalles de la propuesta -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="mb-0"><i class="fas fa-lightbulb me-2"></i>Detalles de la Propuesta</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-section">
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
                            </div>

                            <div class="col-lg-4">
                                <!-- Estado y documentos -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="mb-0"><i class="fas fa-cog me-2"></i>Configuración</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-section">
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
                                </div>

                                <!-- Documentos adjuntos -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="mb-0"><i class="fas fa-paperclip me-2"></i>Documentos Adjuntos</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-section">
                                            <h6 class="section-title">Documentos actuales</h6>
                                            <div>
                                                <a href="<?= htmlspecialchars($inscripcion['ruta_propuesta_pdf']) ?>" class="documento-link" target="_blank">
                                                    <i class="fas fa-file-pdf me-1"></i> Propuesta PDF
                                                </a>
                                                <a href="<?= htmlspecialchars($inscripcion['ruta_propuesta_jpg']) ?>" class="documento-link" target="_blank">
                                                    <i class="fas fa-file-image me-1"></i> Imagen
                                                </a>
                                                <a href="<?= htmlspecialchars($inscripcion['ruta_resena_obra']) ?>" class="documento-link" target="_blank">
                                                    <i class="fas fa-file-alt me-1"></i> Reseña
                                                </a>
                                                <a href="<?= htmlspecialchars($inscripcion['ruta_documento_identidad']) ?>" class="documento-link" target="_blank">
                                                    <i class="fas fa-id-card me-1"></i> Documento ID
                                                </a>
                                                <?php if (!empty($inscripcion['ruta_otros_documentos'])): ?>
                                                    <a href="<?= htmlspecialchars($inscripcion['ruta_otros_documentos']) ?>" class="documento-link" target="_blank">
                                                        <i class="fas fa-file-archive me-1"></i> Otros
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
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-between mb-4">
                                    <a href="detalle_inscripcion.php?id=<?= $id_inscripcion ?>" class="btn btn-secondary btn-volver">
                                        <i class="fas fa-times me-1"></i> Cancelar
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-1"></i> Guardar Cambios
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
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