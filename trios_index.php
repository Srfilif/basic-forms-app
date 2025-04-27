<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscripción - Festival Internacional Ipiales Cuna de Grandes Tríos</title>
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
        
        .header img {
            max-height: 80px;
        }
        
        .header-content {
            display: flex;
            align-items: center;
        }
        
        .header-title {
            margin-left: 20px;
        }
        
        .header-title h1 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0;
        }
        
        .header-title p {
            font-size: 1.2rem;
            margin-bottom: 0;
            opacity: 0.9;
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
        
        .required:after {
            content: " *";
            color: #dc3545;
        }
        
        .form-step {
            display: none;
        }
        
        .form-step.active {
            display: block;
        }
        
        .step-navigation {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
        }
        
        .step-indicator {
            margin: 30px 0;
            display: flex;
            justify-content: center;
        }
        
        .step-indicator .step {
            width: 120px;
            text-align: center;
            position: relative;
        }
        
        .step-indicator .step-icon {
            background-color: #e9ecef;
            color: #6c757d;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-weight: bold;
            position: relative;
            z-index: 2;
        }
        
        .step-indicator .step.active .step-icon {
            background-color: var(--accent-color);
            color: white;
        }
        
        .step-indicator .step.completed .step-icon {
            background-color: var(--secondary-color);
            color: white;
        }
        
        .step-indicator .step-label {
            font-size: 0.85rem;
            color: #6c757d;
        }
        
        .step-indicator .step.active .step-label,
        .step-indicator .step.completed .step-label {
            color: var(--primary-color);
            font-weight: 600;
        }
        
        .step-indicator .step-line {
            position: absolute;
            width: 100%;
            height: 3px;
            background-color: #e9ecef;
            top: 20px;
            left: 50%;
            z-index: 1;
        }
        
        .step:last-child .step-line {
            display: none;
        }
        
        .step.completed .step-line {
            background-color: var(--secondary-color);
        }
        
        .btn-navigation {
            padding: 8px 24px;
            font-weight: 500;
        }
        
        .btn-prev {
            background-color: #6c757d;
            border: none;
        }
        
        .btn-next, .btn-submit {
            background-color: var(--secondary-color);
            border: none;
        }
        
        .btn-prev:hover {
            background-color: #5a6268;
        }
        
        .btn-next:hover, .btn-submit:hover {
            background-color: var(--primary-color);
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.25rem rgba(15, 97, 166, 0.25);
        }
        
        .form-label {
            font-weight: 500;
        }
        
        .form-text {
            font-size: 0.85rem;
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
            <div class="header-content">
                <div class="header-logo">
                    <img src="/api/placeholder/80/80" alt="Logo Alcaldía de Ipiales" class="img-fluid">
                </div>
                <div class="header-title">
                    <h1>XVII FESTIVAL INTERNACIONAL</h1>
                    <p>IPIALES CUNA DE GRANDES TRÍOS</p>
                </div>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="form-container">
                    <h2 class="text-center mb-4">Formulario de Inscripción</h2>
                    <p class="text-center mb-4">Convocatoria para el Diseño de la Imagen Oficial del Festival</p>
                    
                    <!-- Indicador de pasos -->
                    <div class="step-indicator">
                        <div class="step active" id="step-indicator-1">
                            <div class="step-icon">1</div>
                            <div class="step-line"></div>
                            <div class="step-label">Información Personal</div>
                        </div>
                        <div class="step" id="step-indicator-2">
                            <div class="step-icon">2</div>
                            <div class="step-line"></div>
                            <div class="step-label">Propuesta</div>
                        </div>
                        <div class="step" id="step-indicator-3">
                            <div class="step-icon">3</div>
                            <div class="step-line"></div>
                            <div class="step-label">Documentos</div>
                        </div>
                        <div class="step" id="step-indicator-4">
                            <div class="step-icon">4</div>
                            <div class="step-label">Confirmación</div>
                        </div>
                    </div>
                    
                    <form id="inscripcionForm" action="../api/process_form.php" method="POST" enctype="multipart/form-data">
                        <!-- Paso 1: Información Personal -->
                        <div class="form-step active" id="step1">
                            <h4 class="step-title"><i class="fas fa-user me-2"></i>Información Personal</h4>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="nombres" class="form-label required">Nombre del Proponente</label>
                                    <input type="text" class="form-control" id="nombres" name="nombres" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="documento" class="form-label required">Documento de Identidad</label>
                                    <input type="text" class="form-control" id="documento" name="documento" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="telefono" class="form-label required">Número Telefónico de Contacto</label>
                                    <input type="tel" class="form-control" id="telefono" name="telefono" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label required">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                                <div class="col-12">
                                    <label for="ciudad" class="form-label required">Ciudad de Origen</label>
                                    <input type="text" class="form-control" id="ciudad" name="ciudad" required>
                                </div>
                            </div>
                            
                            <div class="step-navigation">
                                <div></div> <!-- Espacio vacío para mantener la alineación -->
                                <button type="button" class="btn btn-primary btn-next btn-navigation" onclick="nextStep(1)">
                                    Siguiente <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Paso 2: Información de la Propuesta -->
                        <div class="form-step" id="step2">
                            <h4 class="step-title"><i class="fas fa-palette me-2"></i>Información de la Propuesta</h4>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="titulo_propuesta" class="form-label required">Título de la Propuesta</label>
                                    <input type="text" class="form-control" id="titulo_propuesta" name="titulo_propuesta" required>
                                </div>
                                <div class="col-12">
                                    <label for="descripcion" class="form-label required">Descripción Breve</label>
                                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required></textarea>
                                    <div class="form-text">Proporcione una breve descripción de su propuesta gráfica.</div>
                                </div>
                                <div class="col-12">
                                    <label for="concepto" class="form-label">Concepto y Significado</label>
                                    <textarea class="form-control" id="concepto" name="concepto" rows="4"></textarea>
                                    <div class="form-text">Explique el concepto y significado detrás de su diseño (opcional).</div>
                                </div>
                            </div>
                            
                            <div class="step-navigation">
                                <button type="button" class="btn btn-secondary btn-prev btn-navigation" onclick="prevStep(2)">
                                    <i class="fas fa-arrow-left me-2"></i> Anterior
                                </button>
                                <button type="button" class="btn btn-primary btn-next btn-navigation" onclick="nextStep(2)">
                                    Siguiente <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Paso 3: Documentos Requeridos -->
                        <div class="form-step" id="step3">
                            <h4 class="step-title"><i class="fas fa-file-upload me-2"></i>Documentos Requeridos</h4>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="propuesta_pdf" class="form-label required">Propuesta Gráfica (PDF o TIFF)</label>
                                    <input type="file" class="form-control" id="propuesta_pdf" name="propuesta_pdf" accept=".pdf,.tiff" required>
                                    <div class="form-text">Suba su propuesta gráfica en formato PDF o TIFF.</div>
                                </div>
                                <div class="col-12">
                                    <label for="propuesta_jpg" class="form-label required">Propuesta Gráfica (JPG)</label>
                                    <input type="file" class="form-control" id="propuesta_jpg" name="propuesta_jpg" accept=".jpg,.jpeg" required>
                                    <div class="form-text">Suba su propuesta gráfica en formato JPG.</div>
                                </div>
                                <div class="col-12">
                                    <label for="reseña_obra" class="form-label required">Reseña de la Obra (DOCX)</label>
                                    <input type="file" class="form-control" id="reseña_obra" name="reseña_obra" accept=".doc,.docx" required>
                                    <div class="form-text">Suba la reseña de su obra en formato Word.</div>
                                </div>
                                <div class="col-12">
                                    <label for="documento_identidad" class="form-label required">Copia de Documento de Identidad</label>
                                    <input type="file" class="form-control" id="documento_identidad" name="documento_identidad" accept=".pdf,.jpg,.jpeg,.png" required>
                                    <div class="form-text">Suba una copia de su documento de identidad en formato PDF o imagen.</div>
                                </div>
                                <div class="col-12">
                                    <label for="otros_documentos" class="form-label">Otros Documentos</label>
                                    <input type="file" class="form-control" id="otros_documentos" name="otros_documentos">
                                    <div class="form-text">Puede subir otros documentos relevantes si es necesario (opcional).</div>
                                </div>
                            </div>
                            
                            <div class="step-navigation">
                                <button type="button" class="btn btn-secondary btn-prev btn-navigation" onclick="prevStep(3)">
                                    <i class="fas fa-arrow-left me-2"></i> Anterior
                                </button>
                                <button type="button" class="btn btn-primary btn-next btn-navigation" onclick="nextStep(3)">
                                    Siguiente <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Paso 4: Confirmación -->
                        <div class="form-step" id="step4">
                            <h4 class="step-title"><i class="fas fa-check-circle me-2"></i>Confirmación y Envío</h4>
                            <div class="card mb-4">
                                <div class="card-body">
                                    <h5 class="card-title mb-3">Términos y Condiciones</h5>
                                    <p class="card-text">Al enviar este formulario, el proponente entiende y acepta todas las condiciones y requerimientos contemplados en la presente convocatoria para el Diseño de la Imagen Oficial del XVII Festival Internacional Ipiales Cuna de Grandes Tríos.</p>
                                </div>
                            </div>
                            
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="aceptar_terminos" name="aceptar_terminos" required>
                                <label class="form-check-label required" for="aceptar_terminos">
                                    He leído y acepto los términos y condiciones de la convocatoria
                                </label>
                            </div>
                            
                            <div class="mb-4">
                                <label for="observaciones" class="form-label">Observaciones</label>
                                <textarea class="form-control" id="observaciones" name="observaciones" rows="3"></textarea>
                            </div>
                            
                            <div class="step-navigation">
                                <button type="button" class="btn btn-secondary btn-prev btn-navigation" onclick="prevStep(4)">
                                    <i class="fas fa-arrow-left me-2"></i> Anterior
                                </button>
                                <button type="submit" class="btn btn-primary btn-submit btn-navigation">
                                    <i class="fas fa-paper-plane me-2"></i>Enviar Inscripción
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
            <p class="mb-0">&copy; 2025 Alcaldía Municipal de Ipiales - XVII Festival Internacional Ipiales Cuna de Grandes Tríos</p>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Funciones para navegación entre pasos
        function nextStep(currentStep) {
            // Validar campos del paso actual antes de avanzar
            if (!validateStep(currentStep)) return;
            
            // Ocultar paso actual
            document.getElementById('step' + currentStep).classList.remove('active');
            // Mostrar siguiente paso
            document.getElementById('step' + (currentStep + 1)).classList.add('active');
            
            // Actualizar indicadores de paso
            document.getElementById('step-indicator-' + currentStep).classList.add('completed');
            document.getElementById('step-indicator-' + (currentStep + 1)).classList.add('active');
            
            // Scroll al inicio del formulario
            window.scrollTo({
                top: document.getElementById('inscripcionForm').offsetTop - 100,
                behavior: 'smooth'
            });
        }
        
        function prevStep(currentStep) {
            // Ocultar paso actual
            document.getElementById('step' + currentStep).classList.remove('active');
            // Mostrar paso anterior
            document.getElementById('step' + (currentStep - 1)).classList.add('active');
            
            // Actualizar indicadores de paso
            document.getElementById('step-indicator-' + currentStep).classList.remove('active');
            document.getElementById('step-indicator-' + (currentStep - 1)).classList.remove('completed');
            document.getElementById('step-indicator-' + (currentStep - 1)).classList.add('active');
            
            // Scroll al inicio del formulario
            window.scrollTo({
                top: document.getElementById('inscripcionForm').offsetTop - 100,
                behavior: 'smooth'
            });
        }
        
        function validateStep(step) {
            let isValid = true;
            const currentStep = document.getElementById('step' + step);
            
            // Obtener todos los campos requeridos en el paso actual
            const requiredFields = currentStep.querySelectorAll('[required]');
            
            // Validar cada campo requerido
            requiredFields.forEach(field => {
                if (!field.value) {
                    field.classList.add('is-invalid');
                    isValid = false;
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            
            // Si hay campos inválidos, mostrar alerta
            if (!isValid) {
                alert('Por favor complete todos los campos requeridos antes de continuar.');
            }
            
            return isValid;
        }
        
        // Evento de envío del formulario
        document.getElementById('inscripcionForm').addEventListener('submit', function(e) {
            const checkbox = document.getElementById('aceptar_terminos');
            if (!checkbox.checked) {
                e.preventDefault();
                alert('Debe aceptar los términos y condiciones para enviar la inscripción.');
                checkbox.focus();
            }
        });
    </script>
</body>
</html>