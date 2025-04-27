<?php
// Incluir la configuración de la base de datos si es necesario
include_once 'config.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reglamento - XVII Festival Internacional Ipiales Cuna de Grandes Tríos</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome para íconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .reglamento-container {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            margin: 30px auto;
        }
        .reglamento-titulo {
            color: #0d6efd;
            margin-bottom: 30px;
            text-align: center;
            font-weight: bold;
        }
        .festival-header {
            background-color: #f0f0f0;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        .festival-title {
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }
        .festival-subtitle {
            font-size: 1.2rem;
            color: #555;
        }
        .seccion-reglamento {
            margin-bottom: 2rem;
        }
        .seccion-reglamento h4 {
            color: #0d6efd;
            margin-bottom: 1rem;
            font-weight: 600;
        }
        .volver-btn {
            margin-top: 2rem;
        }
        .importante {
            background-color: #f8d7da;
            border-left: 4px solid #dc3545;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }
        .requerimientos-lista {
            background-color: #e2f0d9;
            border-radius: 5px;
            padding: 1.5rem;
            margin-top: 1.5rem;
        }
        .requerimientos-lista ul {
            list-style-type: none;
            padding-left: 0;
        }
        .requerimientos-lista ul li {
            padding: 0.5rem 0;
            border-bottom: 1px solid #c5e0b4;
        }
        .requerimientos-lista ul li:last-child {
            border-bottom: none;
        }
        .requerimientos-lista ul li:before {
            content: "✓ ";
            color: #2e7d32;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="reglamento-container">
                    <div class="festival-header">
                        <h4 class="festival-title">ALCALDÍA MUNICIPAL DE IPIALES</h4>
                        <div class="festival-subtitle">CONVOCATORIA PARA EL DISEÑO DE LA IMAGEN OFICIAL</div>
                        <h3 class="mt-2">XVII FESTIVAL INTERNACIONAL<br>IPIALES CUNA DE GRANDES TRÍOS</h3>
                    </div>
                    
                    <h2 class="reglamento-titulo"><i class="fas fa-file-contract me-2"></i>REGLAMENTO DE LA CONVOCATORIA</h2>
                    
                    <div class="seccion-reglamento">
                        <h4>RESEÑA DEL EVENTO</h4>
                        <p>El Festival Internacional Ipiales Cuna de Grandes Tríos es la muestra viva del sentimiento musical de los ipialeños, orgullosos de su cultura, identidad y tradición, donde cada año, propios y visitantes del mundo, acuden a reafirmar ese legado musical en un gesto de reencuentro y convivencia.</p>
                        <p>El Festival, que cada año se realiza en octubre en Ipiales - Colombia, convoca la atención de millones de personas, que de distintas maneras disfrutan de la magia y la calidad del evento. Veinte mil personas asisten a las presentaciones en vivo, que se transmiten en alta definición al país en señal abierta de televisión y al mundo entero a través de Internet.</p>
                        <p>Cada año, los mejores tríos del mundo y las más destacadas agrupaciones del género en el país, han compartido el escenario con algunos de los artistas más importantes del planeta.</p>
                        <p>El Festival que en el 2024 celebra su décimo séptima versión, es la expresión más pura de nuestra tradición cultural, que se suma a la calidad de los artistas invitados y la excelencia de un evento de talla mundial que se convierte en un atractivo cultural, turístico y comercial.</p>
                    </div>
                    
                    <div class="seccion-reglamento">
                        <h4>OBJETIVO DE LA CONVOCATORIA</h4>
                        <p>Elegir la identidad gráfica que será utilizada a nivel local, regional, nacional e internacional como la imagen oficial del XVII Festival Internacional Ipiales Cuna de Grandes Tríos que se realizará en el año 2024, en todos los productos físicos y digitales, de carácter publicitario y de mercadeo para la promoción, posicionamiento y recordación de marca de este evento cultural.</p>
                    </div>
                    
                    <div class="seccion-reglamento">
                        <h4>A QUIENES VA DIRIGIDA</h4>
                        <p>Personas naturales mayores de 18 años, de nacionalidad colombiana, profesionales, estudiantes y aficionados en diseño gráfico, publicidad, ilustración, animación digital, dibujantes, artistas visuales y plásticos.</p>
                    </div>
                    
                    <div class="seccion-reglamento">
                        <h4>FECHAS DE VIGENCIA DE LA CONVOCATORIA</h4>
                        <ul>
                            <li><strong>Inicio:</strong> martes 16 de enero de 2024</li>
                            <li><strong>Finalización:</strong> lunes 12 de febrero 2024 / 11:59 PM (Hora de Colombia)</li>
                            <li><strong>Exhibición digital de las propuestas:</strong> a partir del martes 13 de febrero de 2024 (incluyendo título y reseña sin el nombre del autor)</li>
                            <li><strong>Exhibición física de las propuestas:</strong> miércoles 14 al viernes 16 de febrero de 2024 (en la ciudad de Ipiales – Nariño).</li>
                            <li><strong>Elección de la propuesta ganadora:</strong> viernes 16 de febrero de 2024</li>
                        </ul>
                        <p class="importante">Las fechas y horas establecidas son inmodificables, por ello los proponentes que no cumplan con los plazos aquí establecidos para efectuar la entrega de la propuesta digital mediante el correo electrónico establecido no serán tenidas en cuenta y por ende no participan.</p>
                    </div>
                    
                    <div class="seccion-reglamento">
                        <h4>ESTÍMULO ECONÓMICO</h4>
                        <p>La Alcaldía Municipal de Ipiales otorgará un único premio al primer lugar por valor de <strong>CINCO MILLONES DE PESOS M/TE ($5.000.000)</strong></p>
                        <p>El autor asume la total responsabilidad frente a cualquier reclamación que pudieran efectuar terceras personas.</p>
                    </div>
                    
                    <div class="seccion-reglamento">
                        <h4>PROCESO DE EVALUACIÓN</h4>
                        <p>La Alcaldía Municipal de Ipiales a través de su Departamento Administrativo de Cultura nombrará un jurado compuesto por tres profesionales expertos que evaluará la totalidad de las propuestas presentadas. Las decisiones que adopte el jurado son inapelables.</p>
                        <p>En caso de que los jurados calificadores determinen efectuar alguna mención de honor, la misma será enviada por correo electrónico.</p>
                    </div>
                    
                    <div class="seccion-reglamento">
                        <h4>CRITERIOS DE EVALUACIÓN</h4>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Criterio</th>
                                        <th>Valor</th>
                                        <th>Descripción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>DISEÑO</strong></td>
                                        <td>30 puntos</td>
                                        <td>Se tendrá en cuenta el sustento conceptual de la propuesta plasmado en la reseña asociado a elementos estéticos y compositivos del diseño tales como: ritmo y equilibrio; innovación en el diseño, textura y color; figura y fondo; movimiento y tipografía.</td>
                                    </tr>
                                    <tr>
                                        <td><strong>PERTINENCIA Y COMPATIBILIDAD SEMÁNTICA</strong></td>
                                        <td>20 puntos</td>
                                        <td>La propuesta debe tener relación directa con el Festival refiriéndose a su concepto de manera específica, en un discurso gráfico identificable.</td>
                                    </tr>
                                    <tr>
                                        <td><strong>SUFICIENCIA</strong></td>
                                        <td>10 puntos</td>
                                        <td>La gráfica de la pieza seleccionada será de comprensión objetiva en términos comunicacionales tanto en contexto nacional como internacional.</td>
                                    </tr>
                                    <tr>
                                        <td><strong>VERSATILIDAD</strong></td>
                                        <td>20 puntos</td>
                                        <td>La propuesta gráfica debe permitir que de ella se deriven piezas alternativas que permitan proyectarse en otros soportes, productos y elementos de difusión y promoción del Festival Internacional Ipiales Cuna de Grandes Tríos. (Banners y animaciones digitales, souvenirs, material impreso).</td>
                                    </tr>
                                    <tr>
                                        <td><strong>ORIGINALIDAD Y CREATIVIDAD</strong></td>
                                        <td>20 puntos</td>
                                        <td>Los detalles gráficos, ilustraciones y fotografías utilizadas serán una propuesta exclusiva del autor participante, no se admiten plagios, ni propuestas basadas en anteriores trabajos.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="seccion-reglamento">
                        <h4>PARTICIPACIÓN DE LA COMUNIDAD EN EL PROCESO DE SELECCIÓN DEL GANADOR</h4>
                        <p>Las obras en formato digital y su reseña, se publicarán (sin el nombre de los autores) en las redes sociales oficiales de la Alcaldía Municipal de Ipiales el martes 13 de febrero.</p>
                        <p>Hasta el viernes 16 de febrero a las 3:00 p.m. (hora de Colombia), la comunidad podrá elegir su favorito mediante sus interacciones en estas redes sociales. Aunque la apreciación del público no tiene un porcentaje específico en el parámetro de evaluación de las obras, sí será tenida en cuenta por parte de los jurados para dirimir un posible empate en la calificación de los ítems de evaluación.</p>
                    </div>
                    
                    <div class="seccion-reglamento">
                        <h4>ESPECIFICACIONES TÉCNICAS</h4>
                        <p>Los participantes deben enviar la propuesta en formato digital de acuerdo con los siguientes requisitos:</p>
                        <ul>
                            <li><strong>Dimensiones:</strong> la propuesta gráfica debe estar diseñada en tamaño medio pliego (50 cm x 70 cm), orientación vertical, en alta resolución (300 ppp) y modo de color CMYK.</li>
                            <li><strong>Formato:</strong> Sólo se aceptarán archivos en formato PDF o TIFF. Adicionalmente la obra debe ser enviada en formato JPG. El archivo debe ser compatible con los sistemas operativos Windows y Mac.</li>
                        </ul>
                    </div>
                    
                    <div class="seccion-reglamento">
                        <h4>CONDICIONES DEL CONCURSO</h4>
                        <ul>
                            <li>La inscripción es totalmente gratuita.</li>
                            <li>La propuesta gráfica deberá ser original e inédita en todas sus partes y no puede haber sido presentada en otro concurso. La obra que se compruebe, haya sido sometida a otro concurso local, nacional o internacional, será descalificada sin que esto genere algún tipo de retribución por parte de la alcaldía Municipal de Ipiales. Si es la propuesta ganadora, se escogerá la obra ubicada en segundo lugar.</li>
                            <li>Serán descartadas las obras que incluyan ilustraciones, vectores, imágenes, fotografías o cualquier recurso gráfico que haga parte de catálogos digitales, portales o aplicaciones de diseño o cuyos derechos pertenezcan a terceras personas o se encuentren disponibles en internet.</li>
                            <li>Si la propuesta gráfica está inspirada o se basa en una fotografía, el participante debe ser el autor de la misma y deberá adjuntar la declaración de su originalidad, certificar que es propietario de los derechos de autor de dicha imagen y contar con la autorización del modelo o modelos registrados.</li>
                            <li>Se recibirá únicamente una (1) propuesta por concursante. No se requiere la entrega impresa de la propuesta artística.</li>
                            <li>La Alcaldía Municipal de Ipiales a través del Departamento Administrativo de Cultura se reserva el derecho de aplicar o modificar en la propuesta seleccionada la información pertinente para la promoción del XVII Festival internacional Ipiales Cuna de Grandes Tríos, como fechas, eslogan y logos institucionales.</li>
                        </ul>
                        <p><strong>Todas las propuestas deben llevar la siguiente información:</strong></p>
                        <ul>
                            <li>XVII Festival Internacional Ipiales Cuna de Grandes Tríos e incluir el logo de la Alcaldía Municipal de Ipiales que se adjunta en los anexos de la presente convocatoria.</li>
                            <li>Cada propuesta debe contener de manera obligatoria: título y un texto explicativo (reseña) en formato de Word en digital, que defina el sentido de la obra, (máximo 1 hoja tamaño carta, letra Arial 12 interlineado 1.5). Dicho texto será expuesto en formato digital y físico junto con cada trabajo presentado.</li>
                            <li>La propuesta debe incluir el formulario de inscripción totalmente diligenciado, incluido en los anexos de esta convocatoria junto con la copia del documento de identidad del participante.</li>
                        </ul>
                        <p class="importante">Las propuestas y los documentos adicionales requeridos deben enviarse al correo electrónico <strong>cultura@ipiales-narino.gov.co</strong> hasta el lunes 12 de febrero de 2024 a las 11:59 PM (Hora de Colombia).</p>
                        <p>El presente reglamento de la convocatoria, así como los anexos (formulario de inscripción, logos institucionales) pueden descargarse de la plataforma <a href="https://www.ipiales-narino.gov.co/" target="_blank">www.ipiales-narino.gov.co</a></p>
                    </div>
                    
                    <div class="seccion-reglamento">
                        <h4>INHABILIDADES</h4>
                        <p>No podrán participar:</p>
                        <ul>
                            <li>Los servidores públicos de la Alcaldía Municipal de Ipiales y sus entidades adscritas.</li>
                            <li>Las personas vinculadas mediante contrato de prestación de servicios a la Alcaldía Municipal de Ipiales y sus entidades adscritas.</li>
                            <li>No podrán participar las propuestas desarrolladas por agrupaciones o colectivos.</li>
                        </ul>
                    </div>
                    
                    <div class="seccion-reglamento">
                        <h4>CESIÓN DE DERECHOS PATRIMONIALES</h4>
                        <p>Todos los derechos de uso, explotación, publicación y divulgación serán cedidos por el autor de la propuesta ganadora a la Alcaldía Municipal de Ipiales, sin restricción alguna, incluyendo los efectos de dicha explotación y utilización del diseño y su desarrollo en cualquier clase de soporte gráfico y publicitario que estime oportuno.</p>
                        <p>No habrá ningún tipo de pago o bonificación alguna por su utilización, para lo cual el autor de la obra ganadora hará la cesión de todos los derechos, que se materializa con la firma del formato de inscripción de la presente convocatoria.</p>
                        <p>La propuesta ganadora de este concurso será la imagen oficial del XVII Festival Internacional Ipiales Cuna de Grandes Tríos en el año 2024 en todos los impresos y medios publicitarios utilizados para fines promocionales, publicitarios y de mercadeo del evento.</p>
                        <p>En virtud de la anterior cesión y en caso de que se requieran modificaciones en la propuesta, la Alcaldía Municipal de Ipiales podrá hacerla sin que medie ningún tipo de autorización por parte del autor. En todo caso, el ganador se compromete a realizar los ajustes a la propuesta que el jurado o la organización del Festival consideren pertinentes si se lo solicitan.</p>
                        <p>La presentación de la propuesta implica para los participantes, la aceptación de todos los términos aquí establecidos, sus condiciones y cumplimiento de los requisitos, así como la cesión de todos los derechos patrimoniales a favor de la Alcaldía Municipal de Ipiales de forma exclusiva e irrestricta. Esta convocatoria podrá declararse desierta por los jurados.</p>
                    </div>
                    
                    <div class="seccion-reglamento">
                        <h4>CAUSALES DE DESCALIFICACIÓN O RECHAZO</h4>
                        <p>Quien incurra en una de las siguientes faltas, será descalificado:</p>
                        <ul>
                            <li>Participación con una propuesta que contenga imágenes de carácter racista, xenofóbico, misógino u homofóbico o que inciten a la violencia.</li>
                            <li>Intento de soborno al jurado o al personal de la organización.</li>
                            <li>Intento de tráfico de influencias con funcionarios de la Alcaldía municipal de Ipiales o miembros de la organización.</li>
                            <li>No cumplir con alguno de los requisitos exigidos en la convocatoria.</li>
                        </ul>
                    </div>
                    
                    <div class="seccion-reglamento">
                        <h4>RESULTADOS</h4>
                        <p>El resultado se emitirá el día viernes 16 de febrero de 2024 mediante acta oficial, firmada por los jurados invitados y el director del Departamento Administrativo de Cultura de la Alcaldía Municipal de Ipiales.</p>
                    </div>
                    
                    <div class="seccion-reglamento">
                        <h4>PUBLICACIONES Y NOTIFICACIONES</h4>
                        <p>Todas las publicaciones y notificaciones relacionadas con la presente convocatoria se realizarán oficialmente mediante los siguientes links:</p>
                        <ul>
                            <li><a href="https://web.facebook.com/AlcaldiaDeIpiales" target="_blank">https://web.facebook.com/AlcaldiaDeIpiales</a></li>
                            <li><a href="https://web.facebook.com/amilcarpantojaipiales" target="_blank">https://web.facebook.com/amilcarpantojaipiales</a></li>
                            <li><a href="https://www.ipiales-narino.gov.co/" target="_blank">https://www.ipiales-narino.gov.co/</a></li>
                        </ul>
                    </div>
                    
                    <div class="seccion-reglamento">
                        <h4>DERECHOS Y DEBERES</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="text-primary">Derechos de los participantes</h5>
                                <ul>
                                    <li>Recibir oportunamente la convocatoria.</li>
                                    <li>Recibir aclaración de dudas por vía telefónica, online, o en la dirección estipulada, en las fechas y horarios establecidos.</li>
                                </ul>
                                
                                <h5 class="text-primary mt-4">Deberes de los participantes</h5>
                                <ul>
                                    <li>Entregar el material diligenciado en su totalidad, en las fechas y horarios establecidos.</li>
                                    <li>Conocer y aceptar las condiciones de participación establecidas en esta convocatoria.</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5 class="text-primary">Derechos de la organización</h5>
                                <ul>
                                    <li>Descartar las propuestas que no cumplan con cualquiera de los requisitos estipulados.</li>
                                    <li>Velar para que todos los participantes se acojan a las bases, condiciones de participación y demás aspectos expresados en esta convocatoria.</li>
                                </ul>
                                
                                <h5 class="text-primary mt-4">Deberes de la organización</h5>
                                <ul>
                                    <li>Dar a conocer el resultado de la convocatoria oportunamente.</li>
                                    <li>Habilitar un lugar y un número telefónico de atención en el que se aclaren dudas y se dé información acerca de la convocatoria.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="seccion-reglamento">
                        <h4>CONTACTOS</h4>
                        <p><strong>Departamento Administrativo de Cultura / Alcaldía Municipal de Ipiales</strong></p>
                        <p>Carrera 6 # 8-75 Plaza 20 de Julio / Ipiales – Nariño - Colombia</p>
                        <p>E-mail: <a href="mailto:cultura@ipiales-narino.gov.co">cultura@ipiales-narino.gov.co</a></p>
                        <p>Línea de atención gratuita: 602 7734044 – 602 7732096</p>
                        <p>Cel / WhatsApp 3176044160</p>
                    </div>
                    
                    <div class="requerimientos-lista">
                        <h4 class="text-center mb-4">RESUMEN DE REQUERIMIENTOS PARA LA PARTICIPACIÓN</h4>
                        <ul>
                            <li>PROPUESTA GRÁFICA EN FORMATO PDF O TIFF</li>
                            <li>PROPUESTA GRÁFICA EN FORMATO JPG</li>
                            <li>RESEÑA DE LA OBRA EN ARCHIVO DE WORD</li>
                            <li>FORMULARIO DE INSCRIPCIÓN TOTALMENTE DILIGENCIADO</li>
                            <li>COPIA DEL DOCUMENTO DE IDENTIDAD</li>
                        </ul>
                    </div>
                    
                    <div class="text-center volver-btn">
                        <a href="index.php" class="btn btn-primary"><i class="fas fa-arrow-left me-2"></i>Volver al formulario de inscripción</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>