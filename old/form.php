<?php
session_start();
$message = '';
$form_data = [];

// Si se envió el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Información básica del formulario
    $form_data['title'] = $_POST['form_title'] ?? '';
    $form_data['description'] = $_POST['form_description'] ?? '';
    $form_data['action'] = $_POST['form_action'] ?? 'process_form.php';
    $form_data['method'] = $_POST['form_method'] ?? 'POST';
    $form_data['enctype'] = isset($_POST['form_files']) ? 'multipart/form-data' : '';
    
    // Campos del formulario
    $field_names = $_POST['field_name'] ?? [];
    $field_labels = $_POST['field_label'] ?? [];
    $field_types = $_POST['field_type'] ?? [];
    $field_required = $_POST['field_required'] ?? [];
    $field_placeholder = $_POST['field_placeholder'] ?? [];
    
    $form_data['fields'] = [];
    
    // Procesar campos
    for ($i = 0; $i < count($field_names); $i++) {
        if (!empty($field_names[$i]) && !empty($field_labels[$i])) {
            $form_data['fields'][] = [
                'name' => $field_names[$i],
                'label' => $field_labels[$i],
                'type' => $field_types[$i],
                'required' => isset($field_required[$i]) ? true : false,
                'placeholder' => $field_placeholder[$i] ?? ''
            ];
        }
    }
    
    // Generar código PHP del formulario
    $output = generateFormCode($form_data);
    
    // Nombre base para archivos y tabla
    $base_name = preg_replace('/[^a-z0-9_-]/i', '_', strtolower($form_data['title']));
    $filename = $base_name . '_form.php';
    
    // Crear directorio api si no existe
    if (!is_dir('api')) {
        mkdir('api', 0755);
    }
    
    // Generar el procesador del formulario
    $processor_name = $base_name . '_fprocess.php';
    $processor_path = 'api/' . $processor_name;
    $processor_code = generateProcessorCode($form_data, $base_name);
    
    // Guardar archivo del formulario
    $form_saved = file_put_contents($filename, $output);
    
    // Guardar archivo del procesador
    $processor_saved = file_put_contents($processor_path, $processor_code);
    
    if ($form_saved && $processor_saved) {
        $message = "<div class='alert alert-success'>
            <p>Formulario creado correctamente: <a href='$filename' target='_blank'>$filename</a></p>
            <p>Procesador creado correctamente: <a href='$processor_path' target='_blank'>$processor_path</a></p>
        </div>";
    } else {
        $message = "<div class='alert alert-danger'>Error al crear los archivos del formulario.</div>";
    }
    
    // Guardar datos en sesión para posible edición
    $_SESSION['form_data'] = $form_data;
}

/**
 * Genera el código PHP del formulario
 */
function generateFormCode($data) {
    $title = htmlspecialchars($data['title']);
    $description = htmlspecialchars($data['description']);
    
    // Crear nombre para el procesador
    $base_name = preg_replace('/[^a-z0-9_-]/i', '_', strtolower($title));
    $action = "api/{$base_name}_fprocess.php";
    
    $method = htmlspecialchars($data['method']);
    $enctype = $data['enctype'] ? " enctype=\"{$data['enctype']}\"" : "";
    
    $code = <<<EOT
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>$title</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome para íconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #1a3a6c;
            --secondary-color: #0f61a6;
            --accent-color: #f8b500;
            --text-color: #333;
            --light-bg: #f5f7fa;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-color);
            background-color: #f0f2f5;
        }
        
        .header {
            background-color: var(--primary-color);
            color: white;
            padding: 20px 0;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .form-container {
            background-color: white;
            border-radius: 8px;
            padding: 40px;
            box-shadow: 0 0 20px rgba(0,0,0,0.08);
            margin-bottom: 40px;
        }
        
        .form-title {
            color: var(--primary-color);
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--accent-color);
            font-weight: 600;
        }
        
        .required:after {
            content: " *";
            color: #dc3545;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.25rem rgba(15, 97, 166, 0.25);
        }
        
        .btn-submit {
            background-color: var(--secondary-color);
            border: none;
            padding: 8px 24px;
            font-weight: 500;
        }
        
        .btn-submit:hover {
            background-color: var(--primary-color);
        }
        
        .footer {
            background-color: var(--primary-color);
            color: white;
            text-align: center;
            padding: 15px 0;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="text-center">
                <h1>$title</h1>
                <p>$description</p>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="form-container">
                    <h4 class="form-title"><i class="fas fa-edit me-2"></i>Complete el formulario</h4>
                    
                    <?php if (isset(\$_GET['success'])): ?>
                    <div class="alert alert-success">
                        Su información ha sido enviada correctamente.
                    </div>
                    <?php endif; ?>
                    
                    <?php if (isset(\$_GET['error'])): ?>
                    <div class="alert alert-danger">
                        Hubo un problema al procesar su información. Por favor intente nuevamente.
                    </div>
                    <?php endif; ?>
                    
                    <form action="$action" method="$method"$enctype>
                        <div class="row g-3">
EOT;
    
    // Generar campos del formulario
    foreach ($data['fields'] as $field) {
        $name = htmlspecialchars($field['name']);
        $label = htmlspecialchars($field['label']);
        $type = htmlspecialchars($field['type']);
        $required = $field['required'] ? ' required' : '';
        $requiredLabel = $field['required'] ? ' required' : '';
        $placeholder = htmlspecialchars($field['placeholder']);
        
        $code .= <<<EOT

                            <div class="col-md-6">
                                <label for="$name" class="form-label$requiredLabel">$label</label>
EOT;
        
        if ($type === 'textarea') {
            $code .= <<<EOT

                                <textarea class="form-control" id="$name" name="$name" placeholder="$placeholder" rows="3"$required></textarea>
EOT;
        } elseif ($type === 'select') {
            $code .= <<<EOT

                                <select class="form-select" id="$name" name="$name"$required>
                                    <option value="">Seleccione una opción</option>
                                    <!-- Agregar opciones según sea necesario -->
                                    <option value="opcion1">Opción 1</option>
                                    <option value="opcion2">Opción 2</option>
                                    <option value="opcion3">Opción 3</option>
                                </select>
EOT;
        } elseif ($type === 'checkbox') {
            $code .= <<<EOT

                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="$name" name="$name"$required>
                                    <label class="form-check-label" for="$name">$placeholder</label>
                                </div>
EOT;
        } elseif ($type === 'file') {
            $code .= <<<EOT

                                <input type="file" class="form-control" id="$name" name="$name"$required>
                                <div class="form-text">$placeholder</div>
EOT;
        } else {
            $code .= <<<EOT

                                <input type="$type" class="form-control" id="$name" name="$name" placeholder="$placeholder"$required>
EOT;
        }
        
        $code .= <<<EOT

                            </div>
EOT;
    }
    
    $code .= <<<EOT

                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary btn-submit">
                                    <i class="fas fa-paper-plane me-2"></i>Enviar
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <footer class="footer">
        <div class="container">
            <p class="mb-0">&copy; <?php echo date('Y'); ?> - Todos los derechos reservados</p>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
EOT;
    
    return $code;
}

/**
 * Genera el código del procesador del formulario
 */function generateProcessorCode($data, $base_name) {
    $table_name = "form_" . $base_name;
    $title = htmlspecialchars($data['title']);
    
    // Generar SQL para crear la tabla
    $sql = "CREATE TABLE IF NOT EXISTS `$table_name` (\n";
    $sql .= "    `id` INT AUTO_INCREMENT PRIMARY KEY,\n";
    
    $fields_sql = [];
    $fields_php = [];
    $validations = [];
    
    foreach ($data['fields'] as $field) {
        $name = $field['name'];
        $type = $field['type'];
        $required = $field['required'] ?? false;
        
        // Determinar el tipo de columna en SQL para MySQL
        $sql_type = 'VARCHAR(255)';
        
        switch ($type) {
            case 'textarea':
                $sql_type = 'TEXT';
                break;
            case 'number':
                $sql_type = 'INT';
                break;
            case 'date':
                $sql_type = 'DATE';
                break;
            case 'file':
                $sql_type = 'VARCHAR(255)';
                break;
            case 'checkbox':
                $sql_type = 'TINYINT(1)';
                break;
            case 'email':
                $sql_type = 'VARCHAR(100)';
                break;
        }
        
        $fields_sql[] = "    `$name` $sql_type" . ($required ? ' NOT NULL' : ' NULL');
        
        // Código PHP para manejar cada campo
        if ($type === 'file') {
            $fields_php[] = "\$" . $name . " = '';\n" .
                "    if (isset(\$_FILES['$name']) && \$_FILES['$name']['error'] === UPLOAD_ERR_OK) {\n" .
                "        \$upload_dir = '../uploads/';\n" .
                "        if (!is_dir(\$upload_dir)) {\n" .
                "            mkdir(\$upload_dir, 0755, true);\n" .
                "        }\n" .
                "        \$file_name = time() . '_' . basename(\$_FILES['$name']['name']);\n" .
                "        \$upload_path = \$upload_dir . \$file_name;\n" .
                "        if (move_uploaded_file(\$_FILES['$name']['tmp_name'], \$upload_path)) {\n" .
                "            \$" . $name . " = \$file_name;\n" .
                "        }\n" .
                "    }";
            
            if ($required) {
                $validations[] = "    if (empty(\$_FILES['$name']['name'])) {\n" .
                                "        \$errors['$name'] = 'El campo $name es obligatorio';\n" .
                                "    }";
            }
        } elseif ($type === 'checkbox') {
            $fields_php[] = "\$" . $name . " = isset(\$_POST['$name']) ? 1 : 0;";
        } else {
            $fields_php[] = "\$" . $name . " = isset(\$_POST['$name']) ? trim(\$_POST['$name']) : '';";
            
            if ($required) {
                $validations[] = "    if (empty(\$" . $name . ")) {\n" .
                                "        \$errors['$name'] = 'El campo $name es obligatorio';\n" .
                                "    }";
            }
            
            // Validaciones específicas por tipo
            switch ($type) {
                case 'email':
                    $validations[] = "    if (!empty(\$" . $name . ") && !filter_var(\$" . $name . ", FILTER_VALIDATE_EMAIL)) {\n" .
                                    "        \$errors['$name'] = 'Ingrese un email válido';\n" .
                                    "    }";
                    break;
                case 'number':
                    $validations[] = "    if (!empty(\$" . $name . ") && !is_numeric(\$" . $name . ")) {\n" .
                                    "        \$errors['$name'] = 'Ingrese un número válido';\n" .
                                    "    }";
                    break;
                case 'date':
                    $validations[] = "    if (!empty(\$" . $name . ") && !strtotime(\$" . $name . ")) {\n" .
                                    "        \$errors['$name'] = 'Ingrese una fecha válida';\n" .
                                    "    }";
                    break;
            }
        }
    }
    
    $sql .= implode(",\n", $fields_sql);
    $sql .= ",\n    `fecha_registro` TIMESTAMP DEFAULT CURRENT_TIMESTAMP\n";
    $sql .= ") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    
    // Comenzar el código del procesador
    $code = "<?php\n";
    $code .= "/**\n";
    $code .= " * Procesador para el formulario: $title\n";
    $code .= " * Tabla en base de datos: $table_name\n";
    $code .= " * Generado automáticamente\n";
    $code .= " */\n\n";
    
    // Configuración de la base de datos
    $code .= "// Importar la conexión a la base de datos\n";
    $code .= "require_once '../database.php';\n\n";
    
    // Iniciar sesión si es necesario para mensajes flash
    $code .= "// Iniciar sesión para mensajes flash\n";
    $code .= "session_start();\n\n";
    
    // Establecer el conjunto de caracteres
    $code .= "// Establecer el conjunto de caracteres\n";
    $code .= "\$conn->set_charset('utf8mb4');\n\n";
    
    // Crear la tabla si no existe
    $code .= "// Crear la tabla si no existe\n";
    $code .= "\$sql_create_table = <<<SQL\n$sql\nSQL;\n\n";
    
    $code .= "if (!\$conn->query(\$sql_create_table)) {\n";
    $code .= "    die('Error al crear la tabla: ' . \$conn->error);\n";
    $code .= "}\n\n";
    
    // Procesar los datos del formulario
    $code .= "// Procesar los datos del formulario\n";
    $code .= "if (\$_SERVER['REQUEST_METHOD'] === 'POST') {\n";
    $code .= "    \$errors = [];\n\n";
    
    // Agregar validaciones
    if (!empty($validations)) {
        $code .= "    // Validaciones\n";
        $code .= implode("\n", $validations) . "\n\n";
    }
    
    // Agregar el código para manejar cada campo
    $code .= "    // Obtener y sanear los datos del formulario\n";
    $code .= implode("\n", $fields_php) . "\n\n";
    
    // Verificar si hay errores
    $code .= "    // Si hay errores, redireccionar con mensajes\n";
    $code .= "    if (!empty(\$errors)) {\n";
    $code .= "        \$_SESSION['form_errors'] = \$errors;\n";
    $code .= "        \$_SESSION['old_input'] = \$_POST;\n";
    $code .= "        header('Location: ../{$base_name}_form.php');\n";
    $code .= "        exit;\n";
    $code .= "    }\n\n";
    
    // Construir la consulta de inserción
    $code .= "    // Construir y ejecutar la consulta de inserción\n";
    $code .= "    \$sql = \"INSERT INTO `$table_name` (";
    
    $field_names = array_map(function($field) {
        return "`{$field['name']}`";
    }, $data['fields']);
    
    $code .= implode(", ", $field_names);
    $code .= ") VALUES (";
    
    $field_values = array_map(function($field) {
        return "'\$" . $field['name'] . "'";
    }, $data['fields']);
    
    $code .= implode(", ", $field_values);
    $code .= ")\";\n\n";
    
    // Ejecutar la consulta
    $code .= "    if (\$conn->query(\$sql)) {\n";
    $code .= "        \$_SESSION['success_message'] = 'Formulario enviado correctamente';\n";
    $code .= "        header('Location: ../{$base_name}_form.php?success=1');\n";
    $code .= "        exit;\n";
    $code .= "    } else {\n";
    $code .= "        \$_SESSION['error_message'] = 'Error al guardar los datos: ' . \$conn->error;\n";
    $code .= "        header('Location: ../{$base_name}_form.php?error=1');\n";
    $code .= "        exit;\n";
    $code .= "    }\n";
    $code .= "} else {\n";
    $code .= "    // Si se accede directamente sin enviar el formulario\n";
    $code .= "    header('Location: ../{$base_name}_form.php');\n";
    $code .= "    exit;\n";
    $code .= "}\n\n";
    
    // Cerrar la conexión
    $code .= "// Cerrar la conexión\n";
    $code .= "\$conn->close();\n";
    $code .= "?>";
    
    return $code;
}

// Obtener datos guardados en la sesión, si existen
$form_data = $_SESSION['form_data'] ?? [
    'title' => '',
    'description' => '',
    'action' => 'process_form.php',
    'method' => 'POST',
    'enctype' => '',
    'fields' => []
];

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creador de Formularios</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome para íconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #1a3a6c;
            --secondary-color: #0f61a6;
            --accent-color: #f8b500;
            --text-color: #333;
            --light-bg: #f5f7fa;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-color);
            background-color: #f0f2f5;
        }
        
        .header {
            background-color: var(--primary-color);
            color: white;
            padding: 20px 0;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .form-container {
            background-color: white;
            border-radius: 8px;
            padding: 40px;
            box-shadow: 0 0 20px rgba(0,0,0,0.08);
            margin-bottom: 40px;
        }
        
        .step-title {
            color: var(--primary-color);
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--accent-color);
            font-weight: 600;
        }
        
        .field-row {
            background-color: var(--light-bg);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            position: relative;
        }
        
        .remove-field {
            position: absolute;
            top: 10px;
            right: 10px;
            cursor: pointer;
            color: #dc3545;
        }
        
        .btn-primary {
            background-color: var(--secondary-color);
            border: none;
        }
        
        .btn-primary:hover {
            background-color: var(--primary-color);
        }
        
        .footer {
            background-color: var(--primary-color);
            color: white;
            text-align: center;
            padding: 15px 0;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="text-center">
                <h1>Creador de Formularios</h1>
                <p>Crea formularios personalizados de forma fácil y rápida</p>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="form-container">
                    <?php echo $message; ?>
                    
                    <form id="formBuilder" method="POST" action="">
                        <!-- Información básica del formulario -->
                        <h4 class="step-title"><i class="fas fa-info-circle me-2"></i>Información Básica del Formulario</h4>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="form_title" class="form-label">Título del Formulario</label>
                                <input type="text" class="form-control" id="form_title" name="form_title" value="<?php echo htmlspecialchars($form_data['title'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="form_description" class="form-label">Descripción</label>
                                <input type="text" class="form-control" id="form_description" name="form_description" value="<?php echo htmlspecialchars($form_data['description'] ?? ''); ?>">
                            </div>
                            <div class="col-md-4">
                                <label for="form_action" class="form-label">Archivo de Procesamiento</label>
                                <input type="text" class="form-control" id="form_action" name="form_action" value="<?php echo htmlspecialchars($form_data['action'] ?? 'process_form.php'); ?>">
                            </div>
                            <div class="col-md-4">
                                <label for="form_method" class="form-label">Método</label>
                                <select class="form-select" id="form_method" name="form_method">
                                    <option value="POST" <?php echo ($form_data['method'] ?? '') === 'POST' ? 'selected' : ''; ?>>POST</option>
                                    <option value="GET" <?php echo ($form_data['method'] ?? '') === 'GET' ? 'selected' : ''; ?>>GET</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check mt-4">
                                    <input class="form-check-input" type="checkbox" id="form_files" name="form_files" <?php echo !empty($form_data['enctype']) ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="form_files">
                                        Incluir subida de archivos
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Campos del formulario -->
                        <h4 class="step-title"><i class="fas fa-list me-2"></i>Campos del Formulario</h4>
                        
                        <div id="fieldsContainer">
                            <?php if (!empty($form_data['fields'])): ?>
                                <?php foreach ($form_data['fields'] as $index => $field): ?>
                                    <div class="field-row">
                                        <span class="remove-field" onclick="removeField(this)"><i class="fas fa-times"></i></span>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Nombre del Campo</label>
                                                <input type="text" class="form-control" name="field_name[]" value="<?php echo htmlspecialchars($field['name']); ?>" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Etiqueta</label>
                                                <input type="text" class="form-control" name="field_label[]" value="<?php echo htmlspecialchars($field['label']); ?>" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Tipo</label>
                                                <select class="form-select" name="field_type[]">
                                                    <option value="text" <?php echo $field['type'] === 'text' ? 'selected' : ''; ?>>Texto</option>
                                                    <option value="email" <?php echo $field['type'] === 'email' ? 'selected' : ''; ?>>Email</option>
                                                    <option value="tel" <?php echo $field['type'] === 'tel' ? 'selected' : ''; ?>>Teléfono</option>
                                                    <option value="number" <?php echo $field['type'] === 'number' ? 'selected' : ''; ?>>Número</option>
                                                    <option value="date" <?php echo $field['type'] === 'date' ? 'selected' : ''; ?>>Fecha</option>
                                                    <option value="password" <?php echo $field['type'] === 'password' ? 'selected' : ''; ?>>Contraseña</option>
                                                    <option value="textarea" <?php echo $field['type'] === 'textarea' ? 'selected' : ''; ?>>Área de Texto</option>
                                                    <option value="select" <?php echo $field['type'] === 'select' ? 'selected' : ''; ?>>Lista Desplegable</option>
                                                    <option value="checkbox" <?php echo $field['type'] === 'checkbox' ? 'selected' : ''; ?>>Casilla de Verificación</option>
                                                    <option value="file" <?php echo $field['type'] === 'file' ? 'selected' : ''; ?>>Archivo</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Placeholder / Información</label>
                                                <input type="text" class="form-control" name="field_placeholder[]" value="<?php echo htmlspecialchars($field['placeholder'] ?? ''); ?>">
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-check mt-4">
                                                    <input class="form-check-input" type="checkbox" name="field_required[]" <?php echo $field['required'] ? 'checked' : ''; ?>>
                                                    <label class="form-check-label">
                                                        Campo requerido
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="field-row">
                                    <span class="remove-field" onclick="removeField(this)"><i class="fas fa-times"></i></span>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Nombre del Campo</label>
                                            <input type="text" class="form-control" name="field_name[]" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Etiqueta</label>
                                            <input type="text" class="form-control" name="field_label[]" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Tipo</label>
                                            <select class="form-select" name="field_type[]">
                                                <option value="text">Texto</option>
                                                <option value="email">Email</option>
                                                <option value="tel">Teléfono</option>
                                                <option value="number">Número</option>
                                                <option value="date">Fecha</option>
                                                <option value="password">Contraseña</option>
                                                <option value="textarea">Área de Texto</option>
                                                <option value="select">Lista Desplegable</option>
                                                <option value="checkbox">Casilla de Verificación</option>
                                                <option value="file">Archivo</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Placeholder / Información</label>
                                            <input type="text" class="form-control" name="field_placeholder[]">
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check mt-4">
                                                <input class="form-check-input" type="checkbox" name="field_required[]">
                                                <label class="form-check-label">
                                                    Campo requerido
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="mb-4 mt-3">
                            <button type="button" class="btn btn-secondary" onclick="addField()">
                                <i class="fas fa-plus me-2"></i>Agregar Campo
                            </button>
                        </div>
                        
                        <!-- Botón de envío -->
                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-code me-2"></i>Generar Formulario
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <footer class="footer">
        <div class="container">
            <p class="mb-0">&copy; <?php echo date('Y'); ?> - Creador de Formularios</p>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Función para agregar un nuevo campo
        function addField() {
            const container = document.getElementById('fieldsContainer');
            const fieldRowTemplate = `
                <div class="field-row">
                    <span class="remove-field" onclick="removeField(this)"><i class="fas fa-times"></i></span>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nombre del Campo</label>
                            <input type="text" class="form-control" name="field_name[]" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Etiqueta</label>
                            <input type="text" class="form-control" name="field_label[]" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tipo</label>
                            <select class="form-select" name="field_type[]">
                                <option value="text">Texto</option>
                                <option value="email">Email</option>
                                <option value="tel">Teléfono</option>
                                <option value="number">Número</option>
                                <option value="date">Fecha</option>
                                <option value="password">Contraseña</option>
                                <option value="textarea">Área de Texto</option>
                                <option value="select">Lista Desplegable</option>
                                <option value="checkbox">Casilla de Verificación</option>
                                <option value="file">Archivo</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Placeholder / Información</label>
                            <input type="text" class="form-control" name="field_placeholder[]">
                        </div>
                        <div class="col-md-4">
                            <div class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" name="field_required[]">
                                <label class="form-check-label">
                                    Campo requerido
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            // Crear un elemento div temporal para contener la plantilla HTML
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = fieldRowTemplate.trim();
            
            // Agregar el primer hijo (el elemento field-row) al contenedor
            container.appendChild(tempDiv.firstChild);
        }
        
        // Función para eliminar un campo
        function removeField(element) {
            const fieldRow = element.closest('.field-row');
            if (fieldRow) {
                fieldRow.remove();
            }
        }
        
        // Validación del formulario antes de enviar
        document.getElementById('formBuilder').addEventListener('submit', function(e) {
            const fieldsContainer = document.getElementById('fieldsContainer');
            if (fieldsContainer.children.length === 0) {
                e.preventDefault();
                alert('Debe agregar al menos un campo al formulario.');
            }
        });
    </script>
</body>
</html>