<?php
include_once 'includes/auth.php';
$conn = conectarDB(); // <-- LLAMAS a tu función conectarDB()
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
// Función para obtener estadísticas
function obtenerEstadisticas($conn) {
    $estadisticas = [
        'total_inscripciones' => 0,
        'pendientes' => 0,
        'Aprobados' => 0,
        'Rechazados' => 0,
        'inscripciones_hoy' => 0,
        'inscripciones_semana' => 0,
        'ciudades' => []
    ];
    
    // Total de inscripciones
    $sql = "SELECT COUNT(*) as total FROM inscripciones_festival";
    $resultado = $conn->query($sql);
    if ($fila = $resultado->fetch_assoc()) {
        $estadisticas['total_inscripciones'] = $fila['total'];
    }
    
    // Inscripciones por estado
    $sql = "SELECT estado, COUNT(*) as total FROM inscripciones_festival GROUP BY estado";
    $resultado = $conn->query($sql);
    while ($fila = $resultado->fetch_assoc()) {
        if ($fila['estado'] == 'Pendiente') {
            $estadisticas['pendientes'] = $fila['total'];
        } elseif ($fila['estado'] == 'Aprobado') {
            $estadisticas['Aprobados'] = $fila['total'];
        } elseif ($fila['estado'] == 'Rechazado') {
            $estadisticas['Rechazados'] = $fila['total'];
        }
    }
    
    // Inscripciones de hoy
    $sql = "SELECT COUNT(*) as total FROM inscripciones_festival WHERE DATE(fecha_inscripcion) = CURDATE()";
    $resultado = $conn->query($sql);
    if ($fila = $resultado->fetch_assoc()) {
        $estadisticas['inscripciones_hoy'] = $fila['total'];
    }
    
    // Inscripciones de la semana
    $sql = "SELECT COUNT(*) as total FROM inscripciones_festival WHERE fecha_inscripcion >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
    $resultado = $conn->query($sql);
    if ($fila = $resultado->fetch_assoc()) {
        $estadisticas['inscripciones_semana'] = $fila['total'];
    }
    
    // Ciudades más frecuentes
    $sql = "SELECT ciudad_origen, COUNT(*) as total FROM inscripciones_festival GROUP BY ciudad_origen ORDER BY total DESC LIMIT 5";
    $resultado = $conn->query($sql);
    while ($fila = $resultado->fetch_assoc()) {
        $estadisticas['ciudades'][$fila['ciudad_origen']] = $fila['total'];
    }
    
    // Inscripciones por día (últimos 30 días)
    $sql = "SELECT DATE(fecha_inscripcion) as fecha, COUNT(*) as total 
            FROM inscripciones_festival 
            WHERE fecha_inscripcion >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) 
            GROUP BY DATE(fecha_inscripcion) 
            ORDER BY fecha";
    $resultado = $conn->query($sql);
    $estadisticas['inscripciones_diarias'] = [];
    while ($fila = $resultado->fetch_assoc()) {
        $estadisticas['inscripciones_diarias'][$fila['fecha']] = $fila['total'];
    }
    
    return $estadisticas;
}

// Obtener las últimas inscripciones
function obtenerUltimasInscripciones($conn, $limite = 5) {
    $sql = "SELECT id, nombre_proponente, titulo_propuesta, fecha_inscripcion, estado 
            FROM inscripciones_festival 
            ORDER BY fecha_inscripcion DESC 
            LIMIT ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $limite);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    $inscripciones = [];
    while ($fila = $resultado->fetch_assoc()) {
        $inscripciones[] = $fila;
    }
    
    return $inscripciones;
}

// Llamar a las funciones para obtener datos
$estadisticas = obtenerEstadisticas($conn);
$ultimas_inscripciones = obtenerUltimasInscripciones($conn);

// Preparar datos para gráficos en formato JSON
$datos_estados = json_encode([
    'estados' => ['Pendiente', 'Aprobado', 'Rechazado'],
    'totales' => [
        intval($estadisticas['pendientes']), 
        intval($estadisticas['Aprobados']), 
        intval($estadisticas['Rechazados'])
    ]
]);

$datos_diarios = [];
foreach ($estadisticas['inscripciones_diarias'] as $fecha => $total) {
    $datos_diarios[] = ['fecha' => $fecha, 'total' => $total];
}
$datos_inscripciones_diarias = json_encode($datos_diarios);

$datos_ciudades = [];
foreach ($estadisticas['ciudades'] as $ciudad => $total) {
    $datos_ciudades[] = ['ciudad' => $ciudad, 'total' => $total];
}
$datos_ciudades_json = json_encode($datos_ciudades);
?>

<!doctype html>
<html lang="en" class="semi-dark">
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
    <link href="assets/plugins/vectormap/jquery-jvectormap-2.0.2.css" rel="stylesheet" />
    <link href="assets/plugins/highcharts/css/highcharts.css" rel="stylesheet" />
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
    <title>Dashboard - Festival de Inscripciones</title>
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
                <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
                    <!-- Tarjeta: Total de inscripciones -->
                    <div class="col">
                        <div class="card radius-10 border-start border-0 border-3 border-info">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <p class="mb-0 text-secondary">Total de Inscripciones</p>
                                        <h4 class="my-1 text-info"><?php echo $estadisticas['total_inscripciones']; ?></h4>
                                        <p class="mb-0 font-13">Desde el inicio del festival</p>
                                    </div>
                                    <div class="widgets-icons-2 rounded-circle bg-gradient-blues text-white ms-auto">
                                        <i class='bx bxs-group'></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tarjeta: Inscripciones pendientes -->
                    <div class="col">
                        <div class="card radius-10 border-start border-0 border-3 border-warning">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <p class="mb-0 text-secondary">Pendientes</p>
                                        <h4 class="my-1 text-warning"><?php echo $estadisticas['pendientes']; ?></h4>
                                        <p class="mb-0 font-13">Inscripciones por revisar</p>
                                    </div>
                                    <div class="widgets-icons-2 rounded-circle bg-gradient-burning text-white ms-auto">
                                        <i class='bx bxs-time'></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tarjeta: Inscripciones Aprobados -->
                    <div class="col">
                        <div class="card radius-10 border-start border-0 border-3 border-success">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <p class="mb-0 text-secondary">Aprobados</p>
                                        <h4 class="my-1 text-success"><?php echo $estadisticas['Aprobados']; ?></h4>
                                        <p class="mb-0 font-13">Propuestas aceptadas</p>
                                    </div>
                                    <div class="widgets-icons-2 rounded-circle bg-gradient-ohhappiness text-white ms-auto">
                                        <i class='bx bxs-check-circle'></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tarjeta: Inscripciones Rechazados -->
                    <div class="col">
                        <div class="card radius-10 border-start border-0 border-3 border-danger">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <p class="mb-0 text-secondary">Rechazados</p>
                                        <h4 class="my-1 text-danger"><?php echo $estadisticas['Rechazados']; ?></h4>
                                        <p class="mb-0 font-13">Propuestas no aceptadas</p>
                                    </div>
                                    <div class="widgets-icons-2 rounded-circle bg-gradient-bloody text-white ms-auto">
                                        <i class='bx bxs-x-circle'></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Row 2 -->
                <div class="row">
                    <!-- Gráfico de inscripciones por estado -->
                    <div class="col-12 col-lg-8">
                        <div class="card radius-10">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <h6 class="mb-0">Inscripciones por día (últimos 30 días)</h6>
                                    </div>
                                </div>
                                <div class="chart-container-1 mt-4">
                                    <canvas id="chart-inscripciones-diarias"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Gráfico circular de estados -->
                    <div class="col-12 col-lg-4">
                        <div class="card radius-10">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <h6 class="mb-0">Estado de Inscripciones</h6>
                                    </div>
                                </div>
                                <div class="chart-container-2 mt-4">
                                    <canvas id="chart-estados"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Row 3 -->
                <div class="row">
                    <!-- Tabla de últimas inscripciones -->
                    <div class="col-12 col-lg-8">
                        <div class="card radius-10">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <h6 class="mb-0">Últimas Inscripciones</h6>
                                    </div>
                                    <div class="ms-auto">
                                        <a href="inscripciones.php" class="btn btn-sm btn-primary">Ver Todas</a>
                                    </div>
                                </div>
                                <div class="table-responsive mt-3">
                                    <table class="table align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>ID</th>
                                                <th>Proponente</th>
                                                <th>Título</th>
                                                <th>Fecha</th>
                                                <th>Estado</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($ultimas_inscripciones as $inscripcion): ?>
                                            <tr>
                                                <td><?php echo $inscripcion['id']; ?></td>
                                                <td><?php echo htmlspecialchars($inscripcion['nombre_proponente']); ?></td>
                                                <td><?php echo htmlspecialchars($inscripcion['titulo_propuesta']); ?></td>
                                                <td><?php echo date('d/m/Y H:i', strtotime($inscripcion['fecha_inscripcion'])); ?></td>
                                                <td>
                                                    <?php 
                                                    $badge_class = '';
                                                    switch ($inscripcion['estado']) {
                                                        case 'Pendiente':
                                                            $badge_class = 'bg-warning';
                                                            break;
                                                        case 'Aprobado':
                                                            $badge_class = 'bg-success';
                                                            break;
                                                        case 'Rechazado':
                                                            $badge_class = 'bg-danger';
                                                            break;
                                                        default:
                                                            $badge_class = 'bg-secondary';
                                                    }
                                                    ?>
                                                    <span class="badge rounded-pill <?php echo $badge_class; ?>"><?php echo $inscripcion['estado']; ?></span>
                                                </td>
                                                <td>
                                                    <a href="ver_inscripcion.php?id=<?php echo $inscripcion['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                        <i class="bx bx-show-alt"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tarjetas de accesos rápidos y gráfico de ciudades -->
                    <div class="col-12 col-lg-4">
                        <!-- Accesos rápidos -->
                        <div class="card radius-10 mb-3">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <h6 class="mb-0">Accesos Rápidos</h6>
                                    </div>
                                </div>
                                <div class="row row-cols-2 mt-3">
                                    <div class="col mb-3">
                                        <a href="nueva_inscripcion.php" class="btn btn-primary btn-block w-100 d-flex align-items-center justify-content-center">
                                            <i class="bx bx-plus-circle me-1"></i> Nueva Inscripción
                                        </a>
                                    </div>
                                    <div class="col mb-3">
                                        <a href="inscripciones.php?estado=Pendiente" class="btn btn-warning btn-block w-100 d-flex align-items-center justify-content-center">
                                            <i class="bx bx-time me-1"></i> Pendientes
                                        </a>
                                    </div>
                                    <div class="col mb-3">
                                        <a href="reportes.php" class="btn btn-info btn-block w-100 d-flex align-items-center justify-content-center">
                                            <i class="bx bx-pie-chart-alt-2 me-1"></i> Reportes
                                        </a>
                                    </div>
                                    <div class="col mb-3">
                                        <a href="usuarios.php" class="btn btn-secondary btn-block w-100 d-flex align-items-center justify-content-center">
                                            <i class="bx bx-user me-1"></i> Usuarios
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Ciudades más frecuentes -->
                        <div class="card radius-10">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <h6 class="mb-0">Ciudades de Origen</h6>
                                    </div>
                                </div>
                                <div class="chart-container-3 mt-4">
                                    <canvas id="chart-ciudades"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Row 4: Información adicional -->
                <div class="row">
                    <!-- Resumen estadístico adicional -->
                    <div class="col-12">
                        <div class="card radius-10">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <h6 class="mb-0">Actividad Reciente</h6>
                                    </div>
                                </div>
                                
                                <div class="row mt-3">
                                    <div class="col-md-4">
                                        <div class="card border shadow-none radius-10">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center">
                                                    <div class="widget-icon-2 bg-gradient-purple text-white">
                                                        <i class="bx bx-calendar-event"></i>
                                                    </div>
                                                    <div class="ms-auto">
                                                        <h4 class="mb-0 text-purple"><?php echo $estadisticas['inscripciones_hoy']; ?></h4>
                                                    </div>
                                                </div>
                                                <h6 class="text-uppercase mt-3 mb-0">Inscripciones Hoy</h6>
                                                <small class="text-muted">Propuestas registradas en las últimas 24 horas</small>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="card border shadow-none radius-10">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center">
                                                    <div class="widget-icon-2 bg-gradient-cosmic text-white">
                                                        <i class="bx bx-calendar-week"></i>
                                                    </div>
                                                    <div class="ms-auto">
                                                        <h4 class="mb-0 text-cosmic"><?php echo $estadisticas['inscripciones_semana']; ?></h4>
                                                    </div>
                                                </div>
                                                <h6 class="text-uppercase mt-3 mb-0">Inscripciones Semanales</h6>
                                                <small class="text-muted">Propuestas registradas en los últimos 7 días</small>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="card border shadow-none radius-10">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center">
                                                    <div class="widget-icon-2 bg-gradient-moonlit text-white">
                                                        <i class="bx bx-pie-chart-alt"></i>
                                                    </div>
                                                    <?php 
                                                    // Calcular porcentaje de aprobación
                                                    $porcentaje_aprobacion = 0;
                                                    if ($estadisticas['total_inscripciones'] > 0) {
                                                        $porcentaje_aprobacion = round(($estadisticas['Aprobados'] / $estadisticas['total_inscripciones']) * 100);
                                                    }
                                                    ?>
                                                    <div class="ms-auto">
                                                        <h4 class="mb-0 text-moonlit"><?php echo $porcentaje_aprobacion; ?>%</h4>
                                                    </div>
                                                </div>
                                                <h6 class="text-uppercase mt-3 mb-0">Tasa de Aprobación</h6>
                                                <small class="text-muted">Porcentaje de propuestas Aprobados</small>
                                            </div>
                                        </div>
                                    </div>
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
    <script src="assets/plugins/chartjs/js/Chart.min.js"></script>
    <script src="assets/plugins/vectormap/jquery-jvectormap-2.0.2.min.js"></script>
    <script src="assets/plugins/vectormap/jquery-jvectormap-world-mill-en.js"></script>
    <!--app JS-->
    <script src="assets/js/app.js"></script>
    
    <script>
    // Datos para los gráficos
    const estadosData = <?php echo $datos_estados; ?>;
    const inscripcionesDiarias = <?php echo $datos_inscripciones_diarias; ?>;
    const ciudadesData = <?php echo $datos_ciudades_json; ?>;
    
    // Configuración de colores
    const chartColors = {
        pendiente: '#ffc107',
        Aprobado: '#15ca20',
        Rechazado: '#fd3550'
    };
    
    // Gráfico de estados (Pie)
    const ctxEstados = document.getElementById('chart-estados').getContext('2d');
    const chartEstados = new Chart(ctxEstados, {
        type: 'pie',
        data: {
            labels: estadosData.estados,
            datasets: [{
                data: estadosData.totales,
                backgroundColor: [chartColors.pendiente, chartColors.Aprobado, chartColors.Rechazado],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: {
                position: 'bottom',
                labels: {
                    boxWidth: 12
                }
            }
        }
    });
    
    // Gráfico de inscripciones diarias (Line)
    const ctxDiario = document.getElementById('chart-inscripciones-diarias').getContext('2d');
    
    // Preparar datos para el gráfico de líneas
    const fechas = inscripcionesDiarias.map(item => item.fecha);
    const totales = inscripcionesDiarias.map(item => item.total);
    
    const chartDiario = new Chart(ctxDiario, {
        type: 'line',
        data: {
            labels: fechas,
            datasets: [{
                label: 'Inscripciones',
                data: totales,
                fill: false,
                backgroundColor: '#008cff',
                borderColor: '#008cff',
                tension: 0.4,
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true,
                        stepSize: 1
                    }
                }]
            },
            tooltips: {
                mode: 'index',
                intersect: false
            }
        }
    });
    
    // Gráfico de ciudades (Horizontal Bar)
    const ctxCiudades = document.getElementById('chart-ciudades').getContext('2d');
    
    // Preparar datos para el gráfico de barras horizontales
    const ciudades = ciudadesData.map(item => item.ciudad);
    const totalesCiudades = ciudadesData.map(item => item.total);
    
    const chartCiudades = new Chart(ctxCiudades, {
        type: 'horizontalBar',
        data: {
            labels: ciudades,
            datasets: [{
                label: 'Inscripciones',
                data: totalesCiudades,
                backgroundColor: '#8932ff',
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                xAxes: [{
                    ticks: {
                        beginAtZero: true,
                        stepSize: 1
                    }
                }]
            },
            legend: {
                display: false
            }
        }
    });
    </script>
</body>
</html>