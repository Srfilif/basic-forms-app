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

// Generar URL segura usando serve_file.php
$archivo_codificado = urlencode($ruta_relativa);
$ruta_web_segura = "serve_file.php?file=" . $archivo_codificado;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ver Documento</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            text-align: center;
        }
        #pdf-render {
            border: 1px solid #ccc;
            margin-top: 20px;
            max-width: 90%;
            height: auto;
        }
        .controls {
            margin-top: 10px;
        }
        .controls button {
            margin: 0 5px;
            padding: 8px 12px;
        }
        .btn-download {
            text-decoration: none;
        }
    </style>
</head>
<body>

<h2>Visualizador de Documento</h2>

<div class="controls">
    <button onclick="prevPage()">⏪ Página Anterior</button>
    <span>Página: <span id="page-num"></span> / <span id="page-count"></span></span>
    <button onclick="nextPage()">⏩ Página Siguiente</button>
    <button onclick="zoomIn()">🔍 Zoom +</button>
    <button onclick="zoomOut()">🔎 Zoom -</button>
    <a href="<?= htmlspecialchars($ruta_web_segura) ?>" download class="btn-download">
        <button>⬇️ Descargar</button>
    </a>
</div>

<canvas id="pdf-render"></canvas>

<script>
// PDF.js Config
const url = '<?= htmlspecialchars($ruta_web_segura) ?>';
let pdfDoc = null,
    pageNum = 1,
    pageRendering = false,
    pageNumPending = null,
    scale = 1.5,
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
}

// Botón: Página anterior
function prevPage() {
    if (pageNum <= 1) return;
    pageNum--;
    renderPage(pageNum);
}

// Botón: Página siguiente
function nextPage() {
    if (pageNum >= pdfDoc.numPages) return;
    pageNum++;
    renderPage(pageNum);
}

// Botón: Zoom +
function zoomIn() {
    scale += 0.25;
    renderPage(pageNum);
}

// Botón: Zoom -
function zoomOut() {
    if (scale <= 0.5) return;
    scale -= 0.25;
    renderPage(pageNum);
}
</script>

</body>
</html>
