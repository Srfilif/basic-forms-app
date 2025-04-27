<?php
require_once 'includes/auth.php';

// Si ya está autenticado, redirigir al dashboard
if (estaAutenticado()) {
    header("Location: index.php");
    exit;
}

$error = '';
$success = '';

// Procesar formulario de login
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validar datos de entrada
    if (empty($_POST['username']) || empty($_POST['password'])) {
        $error = "Por favor ingrese nombre de usuario y contraseña.";
    } else {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
        
        // Verificar credenciales
        $resultado = verificarUsuario($username, $password);
        
        if ($resultado['exito']) {
            // Iniciar sesión
            iniciarSesion($resultado['usuario']);
            
            // Redirigir al dashboard
            header("Location: index.php");
            exit;
        } else {
            $error = $resultado['mensaje'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <!-- Bootstrap CSS -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="assets/css/app.css" rel="stylesheet">
    <!-- Icons -->
    <link href="assets/css/icons.css" rel="stylesheet">
</head>
<body class="bg-login">
    <div class="wrapper">
        <div class="section-authentication-login d-flex align-items-center justify-content-center">
            <div class="container">
                <div class="row">
                    <div class="col-12 col-lg-10 mx-auto">
                        <div class="card radius-15">
                            <div class="row g-0">
                                <div class="col-lg-6">
                                    <div class="card-body p-5">
                                        <div class="text-center">
                                            <h3 class="mt-4 font-weight-bold">Bienvenido</h3>
                                        </div>
                                        
                                        <?php if ($error): ?>
                                        <div class="alert alert-danger" role="alert">
                                            <?php echo htmlspecialchars($error); ?>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <?php if ($success): ?>
                                        <div class="alert alert-success" role="alert">
                                            <?php echo htmlspecialchars($success); ?>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <div class="form-body mt-4">
                                            <form class="row g-3" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                                                <div class="col-12">
                                                    <label for="username" class="form-label">Nombre de Usuario</label>
                                                    <input type="text" name="username" class="form-control" id="username" placeholder="Usuario" required>
                                                </div>
                                                <div class="col-12">
                                                    <label for="password" class="form-label">Contraseña</label>
                                                    <div class="input-group">
                                                        <input type="password" name="password" class="form-control" id="password" placeholder="Contraseña" required>
                                                        <span class="input-group-text"><i class="bx bx-hide"></i></span>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="d-grid">
                                                        <button type="submit" class="btn btn-primary">Iniciar Sesión</button>
                                                    </div>
                                                </div>
                                                <div class="col-12 text-center">
                                                    <p>¿No tienes una cuenta? <a href="registro.php">Registrarse</a></p>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <img src="assets/images/login-images/login-cover.jpg" class="card-img login-img h-100" alt="...">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script>
    // Función para mostrar/ocultar contraseña
    document.querySelector('.input-group-text').addEventListener('click', function() {
        const passwordField = document.getElementById('password');
        const icon = this.querySelector('i');
        
        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            icon.classList.remove('bx-hide');
            icon.classList.add('bx-show');
        } else {
            passwordField.type = 'password';
            icon.classList.remove('bx-show');
            icon.classList.add('bx-hide');
        }
    });
    </script>
</body>
</html>