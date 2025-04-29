<?php
include('includes/auth.php');
$conn = conectarDB();

if (!isset($_GET['id']) || !isset($_GET['tipo'])) {
    die('Solicitud incorrecta.');
}

$id = intval($_GET['id']);
$tipo = $_GET['tipo'];

$tipos_validos = [
    'propuesta_pdf' => 'ruta_propuesta_pdf',
    'propuesta_jpg' => 'ruta_propuesta_jpg',
    'resena_obra' => 'ruta_resena_obra',
    'documento_identidad' => 'ruta_documento_identidad',
    'otros_documentos' => 'ruta_otros_documentos'
];

if (!isset($tipos_validos[$tipo])) {
    die('Tipo de documento no válido.');
}

$query = $conn->prepare("SELECT " . $tipos_validos[$tipo] . " FROM inscripciones_festival WHERE id = ?");
$query->bind_param("i", $id);
$query->execute();
$resultado = $query->get_result();

if ($resultado->num_rows == 0) {
    die('Inscripción no encontrada.');
}

$inscripcion = $resultado->fetch_assoc();
$ruta_relativa = $inscripcion[$tipos_validos[$tipo]];

// Validar ruta
$ruta_fisica = realpath("api/" . $ruta_relativa);

if (!$ruta_fisica || !file_exists($ruta_fisica)) {
    echo '<h2 style="color: red;">❌ No existe el archivo en:</h2>';
    echo '<p><code>' . htmlspecialchars("../api/" . $ruta_relativa) . '</code></p>';
    exit;
}

// Obtener información del archivo
$extension = strtolower(pathinfo($ruta_fisica, PATHINFO_EXTENSION));
$nombre_archivo = basename($ruta_fisica);
$tamano_archivo = filesize($ruta_fisica);
$fecha_modificacion = date("d/m/Y H:i:s", filemtime($ruta_fisica));

// Generar URL segura usando serve_file.php
$archivo_codificado = urlencode($ruta_relativa);
$ruta_web_segura = "serve_file.php?file=" . $archivo_codificado;

// Determinar tipo de contenido
$es_pdf = in_array($extension, ['pdf']);
$es_imagen = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
$es_documento = in_array($extension, ['docx', 'doc', 'xlsx', 'xls', 'pptx', 'ppt']);
$es_texto = in_array($extension, ['txt', 'csv', 'json', 'xml']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualizador de Documentos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/docx/7.8.2/docx.js"></script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        .document-container {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 20px;
            margin-top: 20px;
        }
        .document-viewer {
            border: 1px solid #dee2e6;
            border-radius: 5px;
            margin: 20px 0;
            min-height: 500px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
            overflow: auto;
        }
        .file-info {
            background-color: #f1f1f1;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .file-info-item {
            margin-bottom: 5px;
        }
        .controls {
            margin-bottom: 20px;
        }
        #pdf-render {
            max-width: 100%;
            box-shadow: 0 0 5px rgba(0,0,0,0.2);
        }
        #image-viewer {
            max-width: 100%;
            max-height: 80vh;
            box-shadow: 0 0 5px rgba(0,0,0,0.2);
        }
        .unsupported-format {
            padding: 20px;
            text-align: center;
            color: #6c757d;
        }
        .btn-download {
            min-width: 120px;
        }
        .zoom-level {
            min-width: 80px;
            text-align: center;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="row">
            <div class="col-12">
                <h2 class="mb-4"><i class="bi bi-file-earmark-text"></i> Visualizador de Documentos</h2>
                
                <div class="file-info">
                    <div class="file-info-item"><strong>Nombre:</strong> <?= htmlspecialchars($nombre_archivo) ?></div>
                    <div class="file-info-item"><strong>Tipo:</strong> <?= strtoupper($extension) ?></div>
                    <div class="file-info-item"><strong>Tamaño:</strong> <?= formatSizeUnits($tamano_archivo) ?></div>
                    <div class="file-info-item"><strong>Última modificación:</strong> <?= $fecha_modificacion ?></div>
                </div>
                
                <div class="controls d-flex flex-wrap align-items-center gap-2 mb-3">
                    <a href="<?= htmlspecialchars($ruta_web_segura) ?>" download class="btn btn-primary btn-download">
                        <i class="bi bi-download"></i> Descargar
                    </a>
                    
                    <?php if($es_pdf): ?>
                    <div class="btn-group">
                        <button class="btn btn-outline-secondary" onclick="prevPage()">
                            <i class="bi bi-chevron-left"></i> Anterior
                        </button>
                        <span class="btn btn-light">
                            Página <span id="page-num">1</span> de <span id="page-count">?</span>
                        </span>
                        <button class="btn btn-outline-secondary" onclick="nextPage()">
                            <i class="bi bi-chevron-right"></i> Siguiente
                        </button>
                    </div>
                    
                    <div class="btn-group ms-2">
                        <button class="btn btn-outline-secondary" onclick="zoomOut()">
                            <i class="bi bi-zoom-out"></i>
                        </button>
                        <span class="btn btn-light zoom-level" id="zoom-level">100%</span>
                        <button class="btn btn-outline-secondary" onclick="zoomIn()">
                            <i class="bi bi-zoom-in"></i>
                        </button>
                    </div>
                    <?php endif; ?>
                    
                    <a href="javascript:history.back()" class="btn btn-outline-secondary ms-auto">
                        <i class="bi bi-arrow-left"></i> Volver
                    </a>
                </div>
                
                <div class="document-viewer">
                    <?php if($es_pdf): ?>
                        <canvas id="pdf-render"></canvas>
                        <script>
                            // PDF.js Config
                            const url = '<?= htmlspecialchars($ruta_web_segura) ?>';
                            let pdfDoc = null,
                                pageNum = 1,
                                pageRendering = false,
                                pageNumPending = null,
                                scale = 1.0,
                                canvas = document.getElementById('pdf-render'),
                                ctx = canvas.getContext('2d');

                            // Cargar PDF
                            pdfjsLib.getDocument(url).promise.then(function(pdfDoc_) {
                                pdfDoc = pdfDoc_;
                                document.getElementById('page-count').textContent = pdfDoc.numPages;
                                renderPage(pageNum);
                            });

                            // Renderizar página
                            function renderPage(num) {
                                pageRendering = true;
                                pdfDoc.getPage(num).then(function(page) {
                                    let viewport = page.getViewport({scale: scale});
                                    canvas.height = viewport.height;
                                    canvas.width = viewport.width;

                                    let renderContext = {
                                        canvasContext: ctx,
                                        viewport: viewport
                                    };
                                    let renderTask = page.render(renderContext);

                                    renderTask.promise.then(function() {
                                        pageRendering = false;
                                        if (pageNumPending !== null) {
                                            renderPage(pageNumPending);
                                            pageNumPending = null;
                                        }
                                    });
                                });

                                document.getElementById('page-num').textContent = num;
                                document.getElementById('zoom-level').textContent = Math.round(scale * 100) + '%';
                            }

                            function prevPage() {
                                if (pageNum <= 1) return;
                                pageNum--;
                                renderPage(pageNum);
                            }

                            function nextPage() {
                                if (pageNum >= pdfDoc.numPages) return;
                                pageNum++;
                                renderPage(pageNum);
                            }

                            function zoomIn() {
                                scale += 0.25;
                                renderPage(pageNum);
                            }

                            function zoomOut() {
                                if (scale <= 0.5) return;
                                scale -= 0.25;
                                renderPage(pageNum);
                            }
                        </script>
                    <?php elseif($es_imagen): ?>
                        <img id="image-viewer" src="<?= htmlspecialchars($ruta_web_segura) ?>" alt="<?= htmlspecialchars($nombre_archivo) ?>" class="img-fluid">
                    <?php elseif($es_documento): ?>
                        <div class="unsupported-format">
                            <i class="bi bi-file-earmark-text" style="font-size: 3rem;"></i>
                            <h4>Documento no visualizable</h4>
                            <p>Este tipo de documento (<?= strtoupper($extension) ?>) no se puede visualizar directamente.</p>
                            <p>Por favor descárguelo para ver su contenido.</p>
                        </div>
                    <?php elseif($es_texto): ?>
                        <div class="w-100">
                            <pre class="p-3 bg-light rounded"><?= htmlspecialchars(file_get_contents($ruta_fisica)) ?></pre>
                        </div>
                    <?php else: ?>
                        <div class="unsupported-format">
                            <i class="bi bi-file-earmark" style="font-size: 3rem;"></i>
                            <h4>Formato no soportado</h4>
                            <p>No podemos mostrar una vista previa de este tipo de archivo (<?= strtoupper($extension) ?>).</p>
                            <p>Por favor descárguelo para ver su contenido.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
</body>
</html>

<?php
function formatSizeUnits($bytes) {
    if ($bytes >= 1073741824) {
        $bytes = number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        $bytes = number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        $bytes = number_format($bytes / 1024, 2) . ' KB';
    } elseif ($bytes > 1) {
        $bytes = $bytes . ' bytes';
    } elseif ($bytes == 1) {
        $bytes = $bytes . ' byte';
    } else {
        $bytes = '0 bytes';
    }
    return $bytes;
}
?>