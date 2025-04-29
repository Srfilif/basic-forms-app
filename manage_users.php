<?php
session_start();
require_once 'includes/auth.php'; // Importamos las funciones de autenticación

if (!estaAutenticado()) {
    // Redirigir a la página de inicio de sesión
    header("Location: login.php?error=auth");
    exit;
}

// Verificar si el usuario tiene los permisos adecuados
$rolesPermitidos = ['Administrador', 'Desarrollador'];
if (!in_array($_SESSION['rol'], $rolesPermitidos)) {
    header("Location: dashboard.php?error=permisos");
    exit;
}

// Procesar formulario de creación/edición de usuario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Crear usuario
    if (isset($_POST['action']) && $_POST['action'] === 'crear') {
        $username = trim($_POST['username']);
        $password = $_POST['password'];
        $nombre_completo = trim($_POST['nombre_completo']);
        $email = trim($_POST['email']);
        $rol = trim($_POST['rol']);
        
        $resultado = crearUsuario($username, $password, $nombre_completo, $email, $rol);
        $mensaje = $resultado['mensaje'];
        $exito = $resultado['exito'];
    }
    
    // Editar usuario
    if (isset($_POST['action']) && $_POST['action'] === 'editar') {
        $id = $_POST['id'];
        $nombre_completo = trim($_POST['nombre_completo']);
        $email = trim($_POST['email']);
        $rol = trim($_POST['rol']);
        $activo = isset($_POST['activo']) ? 1 : 0;
        
        $conn = conectarDB();
        $stmt = $conn->prepare("UPDATE usuarios SET nombre_completo = ?, email = ?, rol = ?, activo = ? WHERE id = ?");
        $stmt->bind_param("sssii", $nombre_completo, $email, $rol, $activo, $id);
        
        if ($stmt->execute()) {
            $exito = true;
            $mensaje = "Usuario actualizado correctamente.";
        } else {
            $exito = false;
            $mensaje = "Error al actualizar el usuario.";
        }
        
        $stmt->close();
        $conn->close();
    }
    
    // Cambiar contraseña
    if (isset($_POST['action']) && $_POST['action'] === 'cambiar_password') {
        $id = $_POST['id'];
        $password = $_POST['password'];
        
        $conn = conectarDB();
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hash, $id);
        
        if ($stmt->execute()) {
            $exito = true;
            $mensaje = "Contraseña actualizada correctamente.";
        } else {
            $exito = false;
            $mensaje = "Error al actualizar la contraseña.";
        }
        
        $stmt->close();
        $conn->close();
    }
    
    // Eliminar usuario
    if (isset($_POST['action']) && $_POST['action'] === 'eliminar') {
        $id = $_POST['id'];
        
        // No permitir eliminar al propio usuario
        if ($id == $_SESSION['id']) {
            $exito = false;
            $mensaje = "No puedes eliminar tu propio usuario.";
        } else {
            $conn = conectarDB();
            $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                $exito = true;
                $mensaje = "Usuario eliminado correctamente.";
            } else {
                $exito = false;
                $mensaje = "Error al eliminar el usuario.";
            }
            
            $stmt->close();
            $conn->close();
        }
    }
}

// Obtener usuario específico para edición
$usuario_editar = null;
if (isset($_GET['editar']) && is_numeric($_GET['editar'])) {
    $id = $_GET['editar'];
    $conn = conectarDB();
    $stmt = $conn->prepare("SELECT id, username, nombre_completo, email, rol, activo FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $usuario_editar = $result->fetch_assoc();
    }
    
    $stmt->close();
    $conn->close();
}

// Obtener todos los usuarios
$conn = conectarDB();
$query = "SELECT id, username, nombre_completo, email, rol, fecha_registro, ultimo_acceso, intentos_fallidos, activo FROM usuarios ORDER BY id DESC";
$result = $conn->query($query);
$usuarios = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $usuarios[] = $row;
    }
}
$conn->close();

// Lista de roles disponibles
$roles = ['usuario', 'Administrador', 'Desarrollador', 'Editor', 'Supervisor'];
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
    <link href="assets/plugins/datatable/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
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
    <title>Gestión de Usuarios</title>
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
                <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                    <div class="breadcrumb-title pe-3">Administración</div>
                    <div class="ps-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0 p-0">
                                <li class="breadcrumb-item"><a href="dashboard.php"><i class="bx bx-home-alt"></i></a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Gestión de Usuarios</li>
                            </ol>
                        </nav>
                    </div>
                </div>
                
                <?php if (isset($mensaje)): ?>
                <div class="alert alert-<?php echo $exito ? 'success' : 'danger'; ?> border-0 bg-<?php echo $exito ? 'success' : 'danger'; ?> alert-dismissible fade show">
                    <div class="text-white"><?php echo $mensaje; ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>
                
                <div class="card">
                    <div class="card-body">
                        <div class="d-lg-flex align-items-center mb-4 gap-3">
                            <div class="position-relative">
                                <input type="text" id="searchInput" class="form-control ps-5" placeholder="Buscar Usuario..."> 
                                <span class="position-absolute top-50 product-show translate-middle-y"><i class="bx bx-search"></i></span>
                            </div>
                            <div class="ms-auto">
                                <button type="button" class="btn btn-primary radius-30 mt-2 mt-lg-0" data-bs-toggle="modal" data-bs-target="#agregarUsuarioModal">
                                    <i class="bx bxs-plus-square"></i>Nuevo Usuario
                                </button>
                            </div>
                        </div>
                        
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
                                        <td><?php echo $usuario['id']; ?></td>
                                        <td><?php echo htmlspecialchars($usuario['username']); ?></td>
                                        <td><?php echo htmlspecialchars($usuario['nombre_completo']); ?></td>
                                        <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                                        <td><?php echo htmlspecialchars($usuario['rol']); ?></td>
                                        <td><?php echo $usuario['fecha_registro']; ?></td>
                                        <td><?php echo $usuario['ultimo_acceso'] ?: 'Nunca'; ?></td>
                                        <td>
                                            <?php if ($usuario['activo'] == 1): ?>
                                                <span class="badge bg-success">Activo</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Inactivo</span>
                                            <?php endif; ?>
                                            
                                            <?php if ($usuario['intentos_fallidos'] >= 3): ?>
                                                <span class="badge bg-warning text-dark"><?php echo $usuario['intentos_fallidos']; ?> intentos</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="d-flex order-actions">
                                                <a href="manage_users.php?editar=<?php echo $usuario['id']; ?>" class="ms-1"><i class='bx bxs-edit'></i></a>
                                                
                                                <?php if ($usuario['id'] != $_SESSION['id']): ?>
                                                <a href="javascript:;" class="ms-1 text-danger" onclick="confirmarEliminar(<?php echo $usuario['id']; ?>, '<?php echo htmlspecialchars($usuario['username']); ?>')">
                                                    <i class='bx bxs-trash'></i>
                                                </a>
                                                <?php endif; ?>
                                                
                                                <a href="javascript:;" class="ms-1 text-warning" data-bs-toggle="modal" data-bs-target="#cambiarPasswordModal" 
                                                   onclick="setUsuarioId(<?php echo $usuario['id']; ?>, '<?php echo htmlspecialchars($usuario['username']); ?>')">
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
                
                <!-- Modal Agregar Usuario -->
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
                                                <option value="<?php echo $rol; ?>"><?php echo $rol; ?></option>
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
                
                <!-- Modal Editar Usuario -->
                <?php if ($usuario_editar): ?>
                <div class="modal fade" id="editarUsuarioModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Editar Usuario: <?php echo htmlspecialchars($usuario_editar['username']); ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form method="POST" action="manage_users.php">
                                    <input type="hidden" name="action" value="editar">
                                    <input type="hidden" name="id" value="<?php echo $usuario_editar['id']; ?>">
                                    
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="username_edit" class="form-label">Nombre de Usuario</label>
                                            <input type="text" class="form-control" id="username_edit" value="<?php echo htmlspecialchars($usuario_editar['username']); ?>" disabled>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="email_edit" class="form-label">Email*</label>
                                            <input type="email" class="form-control" id="email_edit" name="email" value="<?php echo htmlspecialchars($usuario_editar['email']); ?>" required>
                                        </div>
                                    </div>
                                    
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="nombre_completo_edit" class="form-label">Nombre Completo</label>
                                            <input type="text" class="form-control" id="nombre_completo_edit" name="nombre_completo" value="<?php echo htmlspecialchars($usuario_editar['nombre_completo']); ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="rol_edit" class="form-label">Rol*</label>
                                            <select class="form-select" id="rol_edit" name="rol" required>
                                                <?php foreach ($roles as $rol): ?>
                                                <option value="<?php echo $rol; ?>" <?php echo ($usuario_editar['rol'] == $rol) ? 'selected' : ''; ?>><?php echo $rol; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="activo" name="activo" <?php echo ($usuario_editar['activo'] == 1) ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="activo">
                                                Usuario Activo
                                            </label>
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
                        var editarModal = new bootstrap.Modal(document.getElementById('editarUsuarioModal'));
                        editarModal.show();
                    });
                </script>
                <?php endif; ?>
                
                <!-- Modal Cambiar Contraseña -->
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
                
                <!-- Modal Confirmar Eliminación -->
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
        <!--end page wrapper -->
        <!--start overlay-->
        <div class="overlay toggle-icon"></div>
        <!--end overlay-->
        <!--Start Back To Top Button-->
        <a href="javaScript:;" class="back-to-top"><i class='bx bxs-up-arrow-alt'></i></a>
        <!--End Back To Top Button-->
        <footer class="page-footer">
            <p class="mb-0">Copyright © 2021. All right reserved.</p>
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
    <script src="assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
    <script src="assets/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
    
    <!--app JS-->
    <script src="assets/js/app.js"></script>
    
    <script>
        $(document).ready(function() {
            // Inicializar DataTable
            var table = $('#usuariosTable').DataTable({
                "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "Todos"]],
                "language": {
                    "search": "Buscar:",
                    "lengthMenu": "Mostrar _MENU_ registros",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    "infoEmpty": "Mostrando 0 a 0 de 0 registros",
                    "infoFiltered": "(filtrado de _MAX_ registros totales)",
                    "zeroRecords": "No se encontraron registros coincidentes",
                    "paginate": {
                        "first": "Primero",
                        "last": "Último",
                        "next": "Siguiente",
                        "previous": "Anterior"
                    }
                }
            });
            
            // Búsqueda personalizada
            $('#searchInput').on('keyup', function() {
                table.search(this.value).draw();
            });
            
            // Validación de formulario crear usuario
            $('#formCrearUsuario').on('submit', function(e) {
                var password = $('#password').val();
                var confirmPassword = $('#confirm_password').val();
                
                if (password !== confirmPassword) {
                    e.preventDefault();
                    alert('Las contraseñas no coinciden');
                    return false;
                }
                
                return true;
            });
            
            // Validación de formulario cambiar contraseña
            $('#formCambiarPassword').on('submit', function(e) {
                var password = $('#new_password').val();
                var confirmPassword = $('#confirm_new_password').val();
                
                if (password !== confirmPassword) {
                    e.preventDefault();
                    alert('Las contraseñas no coinciden');
                    return false;
                }
                
                return true;
            });
        });
        
        // Establecer ID de usuario para cambiar contraseña
        function setUsuarioId(id, username) {
            document.getElementById('usuarioIdPassword').value = id;
            document.getElementById('usernameForPassword').textContent = username;
        }
        
        // Confirmar eliminación de usuario
        function confirmarEliminar(id, username) {
            document.getElementById('usuarioIdEliminar').value = id;
            document.getElementById('usuarioEliminar').textContent = username;
            
            var eliminarModal = new bootstrap.Modal(document.getElementById('eliminarUsuarioModal'));
            eliminarModal.show();
        }
    </script>
</body>
</html>