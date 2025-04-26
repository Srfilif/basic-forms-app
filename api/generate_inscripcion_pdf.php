<?php
require('../assets/lib/fpdf/fpdf.php');
require('../assets/lib/fpdi/src/autoload.php');

use setasign\Fpdi\Fpdi;

// Configuración de la base de datos

include('../database.php');

// Obtener el ID de la inscripción desde la URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID de inscripción no válido");
}

$id_inscripcion = intval($_GET['id']);

// Consultar la inscripción
$sql = "SELECT * FROM inscripciones WHERE id = $id_inscripcion";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("No se encontró la inscripción con ID $id_inscripcion");
}

$inscripcion = $result->fetch_assoc();

// Crear estructura de carpetas para el PDF generado
$fecha_registro = date('d-m-Y', strtotime($inscripcion['fecha_registro']));
$carpeta_inscripciones = 'inscripciones/' . $fecha_registro;
$nombre_archivo = $inscripcion['nombres'] . '_' . $inscripcion['apellidos'] . '.pdf';
$ruta_completa = $carpeta_inscripciones . '/' . $nombre_archivo;

if (!file_exists($carpeta_inscripciones)) {
    mkdir($carpeta_inscripciones, 0777, true);
}

// Crear PDF combinado
$pdf = new Fpdi();

// Primera página con los datos de la inscripción
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Resumen de Inscripcion', 0, 1, 'C');
$pdf->Ln(10);

$pdf->SetFont('Arial', '', 12);
$pdf->Cell(40, 10, 'Numero de Inscripcion:', 0, 0);
$pdf->Cell(0, 10, $inscripcion['id'], 0, 1);
$pdf->Cell(40, 10, 'Fecha Registro:', 0, 0);
$pdf->Cell(0, 10, $inscripcion['fecha_registro'], 0, 1);
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'Datos Personales', 0, 1);
$pdf->SetFont('Arial', '', 12);

$data_personal = [
    'Cedula' => $inscripcion['cedula'],
    'Nombres' => $inscripcion['nombres'],
    'Apellidos' => $inscripcion['apellidos'],
    'Fecha Nacimiento' => $inscripcion['fecha_nacimiento'],
    'Genero' => $inscripcion['genero'],
    'Estado Civil' => $inscripcion['estado_civil'],
    'Profesion' => $inscripcion['profesion']
];

foreach ($data_personal as $label => $value) {
    $pdf->Cell(50, 8, $label . ':', 0, 0);
    $pdf->Cell(0, 8, $value, 0, 1);
}

$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'Datos de Contacto', 0, 1);
$pdf->SetFont('Arial', '', 12);

$data_contacto = [
    'Telefono' => $inscripcion['telefono'],
    'Email' => $inscripcion['email'],
    'Direccion' => $inscripcion['direccion'],
    'Ciudad' => $inscripcion['ciudad']
];

foreach ($data_contacto as $label => $value) {
    $pdf->Cell(50, 8, $label . ':', 0, 0);
    $pdf->Cell(0, 8, $value, 0, 1);
}

$pdf->Ln(5);
if (!empty($inscripcion['observaciones'])) {
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(0, 10, 'Observaciones', 0, 1);
    $pdf->SetFont('Arial', '', 12);
    $pdf->MultiCell(0, 8, $inscripcion['observaciones']);
}

// Agregar los documentos PDF subidos
$documentos = [
    'Documento de Identidad' => $inscripcion['documento_identidad_path'],
    'Curriculum Vitae' => $inscripcion['curriculum_path'],
    'Otros Documentos' => $inscripcion['otros_documentos_path']
];

foreach ($documentos as $titulo => $ruta) {
    if (!empty($ruta) && file_exists($ruta)) {
        try {
            $pageCount = $pdf->setSourceFile($ruta);

            for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
                $pdf->AddPage();
                $pdf->SetFont('Arial', 'B', 14);
                $pdf->Cell(0, 10, $titulo . ' - Pagina ' . $pageNo, 0, 1);
                $pdf->Ln(5);

                $templateId = $pdf->importPage($pageNo);
                $size = $pdf->getTemplateSize($templateId);

                // Ajustar el documento importado al tamaño de la página
                if ($size['width'] > $size['height']) {
                    $pdf->useTemplate($templateId, 0, 30, 210);
                } else {
                    $pdf->useTemplate($templateId, 0, 30, 210, 250);
                }
            }
        } catch (Exception $e) {
            // Continuar si hay un error con un documento
            continue;
        }
    }
}

// Guardar el archivo PDF
$pdf->Output('F', $ruta_completa);

// Mostrar mensaje de éxito
echo "PDF generado exitosamente: <a href='$ruta_completa' target='_blank'>$nombre_archivo</a>";

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Inscripción</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome para íconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .required:after {
            content: " *";
            color: red;
        }

        .form-container {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        .form-title {
            color: #0d6efd;
            margin-bottom: 30px;
            text-align: center;
        }

        .btn-submit {
            background-color: #0d6efd;
            border: none;
            padding: 10px 25px;
            font-weight: 600;
        }

        .btn-submit:hover {
            background-color: #0b5ed7;
        }
    </style>
</head>

<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="form-container">
                    <h2 class="form-title"><i class="fas fa-user-plus me-2"></i>Estado del pdf</h2>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end ">
                        <button type="submit" class="btn btn-primary btn-submit">

                            <i class="fas fa-paper-plane me-2"></i><?php echo "Ir al PDF: <a href='$ruta_completa' target='_blank'>$nombre_archivo</a>";
                                                                    ?>
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>