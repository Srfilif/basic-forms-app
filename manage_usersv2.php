<?php
// Configuración inicial y seguridad
declare(strict_types=1);
session_start();

// Constantes y configuraciones
const ALLOWED_ROLES = ['Administrador', 'Desarrollador'];
require_once 'includes/auth.php';

// Verificaciones de seguridad
if (!estaAutenticado()) {
    header("Location: login.php?error=auth");
    exit;
}

if (!in_array($_SESSION['rol'], ALLOWED_ROLES)) {
    header("Location: dashboard.php?error=permisos");
    exit;
}

// Funciones auxiliares
function sanitizeInput(string $input): string {
    return trim(htmlspecialchars($input));
}

function handleDatabaseOperation(callable $operation): array {
    try {
        $conn = conectarDB();
        return $operation($conn);
    } catch (Exception $e) {
        return ['exito' => false, 'mensaje' => "Error en la operación: " . $e->getMessage()];
    } finally {
        if (isset($conn)) $conn->close();
    }
}

// Procesamiento de formularios
$mensaje = $exito = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'crear':
            $resultado = crearUsuario(
                sanitizeInput($_POST['username']),
                $_POST['password'],
                sanitizeInput($_POST['nombre_completo']),
                sanitizeInput($_POST['email']),
                sanitizeInput($_POST['rol'])
            );
            $mensaje = $resultado['mensaje'];
            $exito = $resultado['exito'];
            break;
            
        case 'editar':
            $resultado = handleDatabaseOperation(function($conn) {
                $stmt = $conn->prepare("UPDATE usuarios SET nombre_completo=?, email=?, rol=?, activo=? WHERE id=?");
                $stmt->bind_param("sssii", 
                    sanitizeInput($_POST['nombre_completo']),
                    sanitizeInput($_POST['email']),
                    sanitizeInput($_POST['rol']),
                    isset($_POST['activo']) ? 1 : 0,
                    $_POST['id']
                );
                
                if ($stmt->execute()) {
                    return ['exito' => true, 'mensaje' => "Usuario actualizado correctamente."];
                }
                return ['exito' => false, 'mensaje' => "Error al actualizar el usuario."];
            });
            $mensaje = $resultado['mensaje'];
            $exito = $resultado['exito'];
            break;
            
        case 'cambiar_password':
            $resultado = handleDatabaseOperation(function($conn) {
                $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE usuarios SET password=? WHERE id=?");
                $stmt->bind_param("si", $hash, $_POST['id']);
                
                if ($stmt->execute()) {
                    return ['exito' => true, 'mensaje' => "Contraseña actualizada correctamente."];
                }
                return ['exito' => false, 'mensaje' => "Error al actualizar la contraseña."];
            });
            $mensaje = $resultado['mensaje'];
            $exito = $resultado['exito'];
            break;
            
        case 'eliminar':
            if ($_POST['id'] == $_SESSION['id']) {
                $exito = false;
                $mensaje = "No puedes eliminar tu propio usuario.";
            } else {
                $resultado = handleDatabaseOperation(function($conn) {
                    $stmt = $conn->prepare("DELETE FROM usuarios WHERE id=?");
                    $stmt->bind_param("i", $_POST['id']);
                    
                    if ($stmt->execute()) {
                        return ['exito' => true, 'mensaje' => "Usuario eliminado correctamente."];
                    }
                    return ['exito' => false, 'mensaje' => "Error al eliminar el usuario."];
                });
                $mensaje = $resultado['mensaje'];
                $exito = $resultado['exito'];
            }
            break;
    }
}

// Obtener datos para la vista
$usuario_editar = null;
if (isset($_GET['editar']) && ctype_digit($_GET['editar'])) {
    $usuario_editar = handleDatabaseOperation(function($conn) {
        $stmt = $conn->prepare("SELECT id, username, nombre_completo, email, rol, activo FROM usuarios WHERE id=?");
        $stmt->bind_param("i", $_GET['editar']);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows === 1 ? $result->fetch_assoc() : null;
    });
}

$usuarios = handleDatabaseOperation(function($conn) {
    $query = "SELECT id, username, nombre_completo, email, rol, fecha_registro, ultimo_acceso, intentos_fallidos, activo 
              FROM usuarios ORDER BY id DESC";
    $result = $conn->query($query);
    return $result->num_rows > 0 ? $result->fetch_all(MYSQLI_ASSOC) : [];
});

$roles = ['usuario', 'Administrador', 'Desarrollador', 'Editor', 'Supervisor'];
?>

<!DOCTYPE html>
<html lang="es" class="semi-dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestión de Usuarios</title>
    
    <!-- Favicon -->
    <link rel="icon" href="assets/images/favicon-32x32.png" type="image/png">
    
    <!-- CSS -->
    <link href="assets/plugins/simplebar/css/simplebar.css" rel="stylesheet">
    <link href="assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet">
    <link href="assets/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet">
    <link href="assets/plugins/datatable/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="assets/css/pace.min.css" rel="stylesheet">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/bootstrap-extended.css" rel="stylesheet">
    <link href="assets/css/app.css" rel="stylesheet">
    <link href="assets/css/icons.css" rel="stylesheet">
    <link href="assets/css/semi-dark.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
</head>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <?php include 'components/sidebar.php'; ?>
        
        <!-- Header -->
        <?php include 'components/header.php'; ?>
        
        <!-- Main Content -->
        <div class="page-wrapper">
            <div class="page-content">
                <!-- Breadcrumb -->
                <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                    <div class="breadcrumb-title pe-3">Administración</div>
                    <div class="ps-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0 p-0">
                                <li class="breadcrumb-item"><a href="dashboard.php"><i class="bx bx-home-alt"></i></a></li>
                                <li class="breadcrumb-item active" aria-current="page">Gestión de Usuarios</li>
                            </ol>
                        </nav>
                    </div>
                </div>
                
                <!-- Alert Messages -->
                <?php if (isset($mensaje)): ?>
                <div class="alert alert-<?= $exito ? 'success' : 'danger' ?> border-0 bg-<?= $exito ? 'success' : 'danger' ?> alert-dismissible fade show">
                    <div class="text-white"><?= htmlspecialchars($mensaje) ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>
                
                <!-- Main Card -->
                <div class="card">
                    <div class="card-body">
                        <!-- Search and Add User -->
                        <div class="d-lg-flex align-items-center mb-4 gap-3">
                            <div class="position-relative">
                                <input type="text" id="searchInput" class="form-control ps-5" placeholder="Buscar Usuario...">
                                <span class="position-absolute top-50 product-show translate-middle-y"><i class="bx bx-search"></i></span>
                            </div>
                            <div class="ms-auto">
                                <button type="button" class="btn btn-primary radius-30 mt-2 mt-lg-0" data-bs-toggle="modal" data-bs-target="#agregarUsuarioModal">
                                    <i class="bx bxs-plus-square"></i> Nuevo Usuario
                                </button>
                            </div>
                        </div>
                        
                        <!-- Users Table -->
                        <div class="table-responsive">
                            <table class="table mb-0" id="usuariosTable">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Usuario</th>
                                        <th>Nombre Completo</th>
                                        <th>Email</th>
                                        <th>Rol</th>
                                        <th>Registro</th>
                                        <th>Último Acceso</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($usuarios as $usuario): ?>
                                    <tr>
                                        <td><?= $usuario['id'] ?></td>
                                        <td><?= htmlspecialchars($usuario['username']) ?></td>
                                        <td><?= htmlspecialchars($usuario['nombre_completo']) ?></td>
                                        <td><?= htmlspecialchars($usuario['email']) ?></td>
                                        <td><?= htmlspecialchars($usuario['rol']) ?></td>
                                        <td><?= $usuario['fecha_registro'] ?></td>
                                        <td><?= $usuario['ultimo_acceso'] ?: 'Nunca' ?></td>
                                        <td>
                                            <span class="badge bg-<?= $usuario['activo'] ? 'success' : 'danger' ?>">
                                                <?= $usuario['activo'] ? 'Activo' : 'Inactivo' ?>
                                            </span>
                                            <?php if ($usuario['intentos_fallidos'] >= 3): ?>
                                            <span class="badge bg-warning text-dark">
                                                <?= $usuario['intentos_fallidos'] ?> intentos
                                            </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="d-flex order-actions">
                                                <a href="manage_users.php?editar=<?= $usuario['id'] ?>" class="ms-1"><i class='bx bxs-edit'></i></a>
                                                
                                                <?php if ($usuario['id'] != $_SESSION['id']): ?>
                                                <a href="javascript:;" class="ms-1 text-danger" onclick="confirmarEliminar(<?= $usuario['id'] ?>, '<?= htmlspecialchars($usuario['username']) ?>')">
                                                    <i class='bx bxs-trash'></i>
                                                </a>
                                                <?php endif; ?>
                                                
                                                <a href="javascript:;" class="ms-1 text-warning" data-bs-toggle="modal" data-bs-target="#cambiarPasswordModal" 
                                                   onclick="setUsuarioId(<?= $usuario['id'] ?>, '<?= htmlspecialchars($usuario['username']) ?>')">
                                                    <i class='bx bxs-key'></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Add User Modal -->
                <div class="modal fade" id="agregarUsuarioModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Agregar Nuevo Usuario</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form method="POST" action="manage_users.php" id="formCrearUsuario">
                                    <input type="hidden" name="action" value="crear">
                                    
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="username" class="form-label">Nombre de Usuario*</label>
                                            <input type="text" class="form-control" id="username" name="username" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="email" class="form-label">Email*</label>
                                            <input type="email" class="form-control" id="email" name="email" required>
                                        </div>
                                    </div>
                                    
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="password" class="form-label">Contraseña*</label>
                                            <input type="password" class="form-control" id="password" name="password" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="confirm_password" class="form-label">Confirmar Contraseña*</label>
                                            <input type="password" class="form-control" id="confirm_password" required>
                                        </div>
                                    </div>
                                    
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="nombre_completo" class="form-label">Nombre Completo</label>
                                            <input type="text" class="form-control" id="nombre_completo" name="nombre_completo">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="rol" class="form-label">Rol*</label>
                                            <select class="form-select" id="rol" name="rol" required>
                                                <?php foreach ($roles as $rol): ?>
                                                <option value="<?= $rol ?>"><?= $rol ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                        <button type="submit" class="btn btn-primary">Guardar</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Edit User Modal -->
                <?php if ($usuario_editar): ?>
                <div class="modal fade" id="editarUsuarioModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Editar Usuario: <?= htmlspecialchars($usuario_editar['username']) ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form method="POST" action="manage_users.php">
                                    <input type="hidden" name="action" value="editar">
                                    <input type="hidden" name="id" value="<?= $usuario_editar['id'] ?>">
                                    
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="username_edit" class="form-label">Nombre de Usuario</label>
                                            <input type="text" class="form-control" id="username_edit" value="<?= htmlspecialchars($usuario_editar['username']) ?>" disabled>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="email_edit" class="form-label">Email*</label>
                                            <input type="email" class="form-control" id="email_edit" name="email" value="<?= htmlspecialchars($usuario_editar['email']) ?>" required>
                                        </div>
                                    </div>
                                    
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="nombre_completo_edit" class="form-label">Nombre Completo</label>
                                            <input type="text" class="form-control" id="nombre_completo_edit" name="nombre_completo" value="<?= htmlspecialchars($usuario_editar['nombre_completo']) ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="rol_edit" class="form-label">Rol*</label>
                                            <select class="form-select" id="rol_edit" name="rol" required>
                                                <?php foreach ($roles as $rol): ?>
                                                <option value="<?= $rol ?>" <?= $usuario_editar['rol'] == $rol ? 'selected' : '' ?>><?= $rol ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="activo" name="activo" <?= $usuario_editar['activo'] ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="activo">Usuario Activo</label>
                                        </div>
                                    </div>
                                    
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                        <button type="submit" class="btn btn-primary">Actualizar</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        new bootstrap.Modal(document.getElementById('editarUsuarioModal')).show();
                    });
                </script>
                <?php endif; ?>
                
                <!-- Change Password Modal -->
                <div class="modal fade" id="cambiarPasswordModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Cambiar Contraseña: <span id="usernameForPassword"></span></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form method="POST" action="manage_users.php" id="formCambiarPassword">
                                    <input type="hidden" name="action" value="cambiar_password">
                                    <input type="hidden" name="id" id="usuarioIdPassword">
                                    
                                    <div class="mb-3">
                                        <label for="new_password" class="form-label">Nueva Contraseña*</label>
                                        <input type="password" class="form-control" id="new_password" name="password" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="confirm_new_password" class="form-label">Confirmar Nueva Contraseña*</label>
                                        <input type="password" class="form-control" id="confirm_new_password" required>
                                    </div>
                                    
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                        <button type="submit" class="btn btn-primary">Cambiar Contraseña</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Delete Confirmation Modal -->
                <div class="modal fade" id="eliminarUsuarioModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Confirmar Eliminación</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <p>¿Está seguro que desea eliminar al usuario <strong id="usuarioEliminar"></strong>?</p>
                                <p class="text-danger">Esta acción no se puede deshacer.</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                <form method="POST" action="manage_users.php">
                                    <input type="hidden" name="action" value="eliminar">
                                    <input type="hidden" name="id" id="usuarioIdEliminar">
                                    <button type="submit" class="btn btn-danger">Eliminar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer and Overlays -->
        <div class="overlay toggle-icon"></div>
        <a href="javaScript:;" class="back-to-top"><i class='bx bxs-up-arrow-alt'></i></a>
        <footer class="page-footer">
            <p class="mb-0">Copyright © <?= date('Y') ?>. All right reserved.</p>
        </footer>
    </div>
    
    <!-- JavaScript -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
    <script src="assets/plugins/metismenu/js/metisMenu.min.js"></script>
    <script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
    <script src="assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
    <script src="assets/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
    <script src="assets/js/app.js"></script>
    
    <script>
        $(document).ready(function() {
            // Initialize DataTable
            const table = $('#usuariosTable').DataTable({
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Todos"]],
                language: {
                    search: "Buscar:",
                    lengthMenu: "Mostrar _MENU_ registros",
                    info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    infoEmpty: "Mostrando 0 a 0 de 0 registros",
                    infoFiltered: "(filtrado de _MAX_ registros totales)",
                    zeroRecords: "No se encontraron registros coincidentes",
                    paginate: {
                        first: "Primero",
                        last: "Último",
                        next: "Siguiente",
                        previous: "Anterior"
                    }
                }
            });
            
            // Custom search
            $('#searchInput').on('keyup', function() {
                table.search(this.value).draw();
            });
            
            // Form validation
            const validatePasswords = (formId, pass1, pass2) => {
                $(formId).on('submit', function(e) {
                    if ($(pass1).val() !== $(pass2).val()) {
                        e.preventDefault();
                        alert('Las contraseñas no coinciden');
                        return false;
                    }
                    return true;
                });
            };
            
            validatePasswords('#formCrearUsuario', '#password', '#confirm_password');
            validatePasswords('#formCambiarPassword', '#new_password', '#confirm_new_password');
        });
        
        // Helper functions
        function setUsuarioId(id, username) {
            document.getElementById('usuarioIdPassword').value = id;
            document.getElementById('usernameForPassword').textContent = username;
        }
        
        function confirmarEliminar(id, username) {
            document.getElementById('usuarioIdEliminar').value = id;
            document.getElementById('usuarioEliminar').textContent = username;
            new bootstrap.Modal(document.getElementById('eliminarUsuarioModal')).show();
        }
    </script>
</body>
</html>