<?php
// Configurar zona horaria para Argentina
date_default_timezone_set('America/Argentina/Buenos_Aires');

// Conexión a la base de datos
require_once 'conexion2.php';
$con = conectar();

// Obtener fecha y hora actuales
$fecha_actual = date('d/m/Y');
$hora_actual = date('H:i');
$dia_actual = date('d');
$mes_actual = date('F');
$año_actual = date('Y');

// Función para convertir mes en español
function mesEnEspanol($mes) {
    $meses = [
        'January' => 'enero',
        'February' => 'febrero', 
        'March' => 'marzo',
        'April' => 'abril',
        'May' => 'mayo',
        'June' => 'junio',
        'July' => 'julio',
        'August' => 'agosto',
        'September' => 'septiembre',
        'October' => 'octubre',
        'November' => 'noviembre',
        'December' => 'diciembre'
    ];
    return $meses[$mes] ?? $mes;
}

$mes_espanol = mesEnEspanol($mes_actual);

// Obtener lista de mérito de la base de datos
$sql_merito = "SELECT d.dni, d.apellido, d.nombre, p.punt_total
               FROM planilla_c p
               INNER JOIN docentes d ON p.id_docente = d.id_docente
               ORDER BY CAST(p.punt_total AS DECIMAL(10,2)) DESC";
$query_merito = mysqli_query($con, $sql_merito);
$docentes_merito = [];
while($row = mysqli_fetch_assoc($query_merito)) {
    $docentes_merito[] = $row;
}

// Obtener tribunal asignado (INCLUIR DNI EN LA CONSULTA)
$sql_tribunal = "SELECT apellido, nombre, cargo, dni 
                 FROM tribunal 
                 WHERE materia = 'Practica Profesionalizante 2'";
$query_tribunal = mysqli_query($con, $sql_tribunal);
$tribunal = [];
while($row = mysqli_fetch_assoc($query_tribunal)) {
    $tribunal[] = $row;
}

// Preparar los datos del tribunal para los campos
$integrante1 = isset($tribunal[0]) ? $tribunal[0]['apellido'] . ', ' . $tribunal[0]['nombre'] : '';
$dni1 = isset($tribunal[0]) ? $tribunal[0]['dni'] : '';

$integrante2 = isset($tribunal[1]) ? $tribunal[1]['apellido'] . ', ' . $tribunal[1]['nombre'] : '';
$dni2 = isset($tribunal[1]) ? $tribunal[1]['dni'] : '';

$integrante3 = isset($tribunal[2]) ? $tribunal[2]['apellido'] . ', ' . $tribunal[2]['nombre'] : '';
$dni3 = isset($tribunal[2]) ? $tribunal[2]['dni'] : '';
?>

<!-- CDN para las librerías de PDF -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<!-- Nueva sección para el Acta - Agregar esto después de la sección 6 -->
<div class="seccion" id="7">
    <div class="card">
        <h1 style="text-align: center; color: white;">Generar Acta de Evaluación</h1>
        <p style="color: white; text-align: center;">Formulario oficial para generar el acta de evaluación de antecedentes</p>
        
        <div class="acta-container" id="acta-container" style="background-color: white; padding: 30px; border-radius: 10px; margin-top: 20px;">
            <form id="formActa" method="POST" action="generar_acta.php">
                
                <!-- Header del documento -->
                <div style="text-align: center; margin-bottom: 30px;">
                    <div style="width: 60px; height: 60px; margin: 0 auto 10px; background: #333; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                        SJ
                    </div>
                    <div style="font-size: 12px; font-weight: bold; color: #000;">
                        GOBIERNO DE LA PROVINCIA<br>
                        MINISTERIO DE EDUCACIÓN<br>
                        SAN JUAN
                    </div>
                </div>
                
                <!-- Información de resolución -->
                <div style="text-align: right; margin: 20px 0; font-size: 14px; color: #000;">
                    CORRESPONDE RESOLUCIÓN N° 
                    <input type="text" name="num_resolucion" value="1410" style="border: none; border-bottom: 1px solid #000; padding: 2px; width: 80px; background: #ffffcc; font-weight: bold;">
                    <br>
                    <input type="text" name="fecha_resolucion" value="07 May 2018" style="border: none; background: #ffffcc; font-weight: bold; padding: 2px; text-align: right; width: 120px;"><br>
                    ANEXO III
                </div>
                
                <!-- Título -->
                <div style="text-align: center; font-weight: bold; margin: 20px 0; text-decoration: underline; color: #000;">
                    EVALUACIÓN DE ANTECEDENTES DE POSTULANTES A CUBRIR<br>
                    HORAS/CARGOS EN LOS INSTITUTOS SUPERIORES DE FORMACIÓN<br>
                    TÉCNICA
                </div>
                
                <!-- ACTA -->
                <div style="text-align: center; font-weight: bold; font-size: 18px; margin: 30px 0 20px; color: #000;">
                    ACTA
                </div>
                
               <!-- Contenido del acta con el texto mejorado y tribunal integrado CON DNI -->
<div style="line-height: 1.8; margin: 20px 0; color: #000;">
    En la ciudad de 
    <input type="text" name="ciudad" value="Caucete" 
        style="border: none; border-bottom: 1px solid #000; padding: 5px; width: 300px; background: #ffffcc; font-weight: bold;">

    de la provincia de San Juan, a 
    <span style="background: #ffffcc; font-weight: bold; padding: 4px;" id="diaActualActa"><?php echo $dia_actual; ?></span>
    días del mes de <span style="background: #ffffcc; font-weight: bold; padding: 4px;" id="mesActualActa"><?php echo $mes_espanol; ?></span>
    de dos mil <span style="background: #ffffcc; font-weight: bold; padding: 4px;" id="añoCortoActa"><?php echo substr($año_actual, -2); ?></span>, 
    siendo las <span style="background: #ffffcc; font-weight: bold; padding: 4px;" id="horaActualActa"><?php echo $hora_actual; ?></span> horas, 
    se reúnen en el local de 

    <input type="text" name="local_reunion" placeholder="Ingrese el local" 
        style="border: none; border-bottom: 1px solid #000; padding: 5px; width: 400px;" required>, 

    el jurado de Evaluación de antecedentes de los aspirantes a cubrir la unidad curricular / cargo 

    <input type="text" name="unidad_curricular" placeholder="Ingrese unidad curricular/cargo" 
        style="border: none; border-bottom: 1px solid #000; padding: 5px; width: 400px;" required>

    de la Tecnicatura Superior en 

    <input type="text" name="tecnicatura" placeholder="Ingrese tecnicatura" 
        style="border: none; border-bottom: 1px solid #000; padding: 5px; width: 350px;" required>

    integrado por:

                    <input type="text" name="integrante1" value="<?php echo htmlspecialchars($integrante1); ?>" placeholder="Primer integrante" style="border: none; border-bottom: 1px solid #000; padding: 2px; min-width: 200px;" required>
                    <br><br>
                    
                    D.N.I. N° 
                    <input type="text" name="dni1" value="<?php echo htmlspecialchars($dni1); ?>" placeholder="DNI" style="border: none; border-bottom: 1px solid #000; padding: 2px; min-width: 100px;" required> por 
                    <input type="text" name="integrante2" value="<?php echo htmlspecialchars($integrante2); ?>" placeholder="Segundo integrante" style="border: none; border-bottom: 1px solid #000; padding: 2px; min-width: 200px;" required>
                    D.N.I. N° 
                    <input type="text" name="dni2" value="<?php echo htmlspecialchars($dni2); ?>" placeholder="DNI" style="border: none; border-bottom: 1px solid #000; padding: 2px; min-width: 100px;" required> por 
                    <input type="text" name="integrante3" value="<?php echo htmlspecialchars($integrante3); ?>" placeholder="Tercer integrante" style="border: none; border-bottom: 1px solid #000; padding: 2px; min-width: 200px;" required>
                    D.N.I. N° 
                    <input type="text" name="dni3" value="<?php echo htmlspecialchars($dni3); ?>" placeholder="DNI" style="border: none; border-bottom: 1px solid #000; padding: 2px; min-width: 100px;" required>
                    <br><br>
                    determinando el siguiente orden de mérito:
                </div>
                
                <!-- Botones para cargar lista de mérito -->
                <div style="text-align: center; margin: 20px 0;" class="no-print">
                    <button type="button" onclick="cargarListaMerito()" style="background-color: #17a2b8; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin: 0 10px;">
                        📋 Cargar Lista de Mérito desde BD
                    </button>
                    <button type="button" onclick="verListaMerito()" style="background-color: #6c757d; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin: 0 10px;">
                        👁️ Ver Lista Completa
                    </button>
                </div>
                
                <!-- Tabla de mérito -->
                <table style="width: 100%; border-collapse: collapse; margin: 20px 0; color: #000;" id="tabla-merito">
                    <thead>
                        <tr>
                            <th style="border: 1px solid #000; padding: 8px; background-color: #f0f0f0; width: 8%;">N° Orden</th>
                            <th style="border: 1px solid #000; padding: 8px; background-color: #f0f0f0; width: 42%;">Apellido y Nombre</th>
                            <th style="border: 1px solid #000; padding: 8px; background-color: #f0f0f0; width: 30%;">D.N.I N°</th>
                            <th style="border: 1px solid #000; padding: 8px; background-color: #f0f0f0; width: 20%;">Puntaje</th>
                        </tr>
                    </thead>
                    <tbody id="tablaDocentesActa">
                        <?php 
                        // Mostrar hasta 15 filas, pero cargar automáticamente los datos desde la BD
                        $max_filas = max(15, count($docentes_merito));
                        for($i = 1; $i <= $max_filas; $i++): 
                            $docente = isset($docentes_merito[$i-1]) ? $docentes_merito[$i-1] : null;
                        ?>
                        <tr>
                            <td style="border: 1px solid #000; padding: 8px; height: 25px; text-align: center;">
                                <?php echo $i; ?>
                            </td>
                            <td style="border: 1px solid #000; padding: 8px;">
                                <input type="text" 
                                       name="docente_<?php echo $i; ?>" 
                                       value="<?php echo $docente ? htmlspecialchars($docente['apellido'] . ', ' . $docente['nombre']) : ''; ?>"
                                       style="border: none; width: 100%; background: transparent;">
                            </td>
                            <td style="border: 1px solid #000; padding: 8px;">
                                <input type="text" 
                                       name="dni_docente_<?php echo $i; ?>" 
                                       value="<?php echo $docente ? htmlspecialchars($docente['dni']) : ''; ?>"
                                       style="border: none; width: 100%; background: transparent;">
                            </td>
                            <td style="border: 1px solid #000; padding: 8px;">
                                <input type="text" 
                                       name="puntaje_<?php echo $i; ?>" 
                                       value="<?php echo $docente ? htmlspecialchars($docente['punt_total']) : ''; ?>"
                                       style="border: none; width: 100%; background: transparent;">
                            </td>
                        </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>
                
                <!-- Cierre del acta -->
                <div style="line-height: 1.8; margin: 20px 0; color: #000;">
                    Siendo las 
                    <input type="text" name="hora_finalizacion" placeholder="hora" style="border: none; border-bottom: 1px solid #000; padding: 2px; width: 60px;">
                    horas, finaliza la valoración de antecedentes y se firma por tres ejemplares para constancia.
                </div>
                
                <!-- Firmas -->
                <div style="display: flex; justify-content: space-between; margin-top: 40px;">
                    <div style="text-align: center; width: 30%; border-top: 1px solid #000; padding-top: 5px; margin-top: 20px; color: #000;">
                        Firma y Aclaración
                    </div>
                    <div style="text-align: center; width: 30%; border-top: 1px solid #000; padding-top: 5px; margin-top: 20px; color: #000;">
                        Firma y Aclaración  
                    </div>
                    <div style="text-align: center; width: 30%; border-top: 1px solid #000; padding-top: 5px; margin-top: 20px; color: #000;">
                        Firma y Aclaración
                    </div>
                </div>
                
                <!-- Botones de acción mejorados -->
                <div style="text-align: center; margin-top: 30px;" class="no-print">
                    <button type="button" onclick="imprimirActa()" style="background-color: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin: 0 5px;">
                        🖨️ Imprimir Acta
                    </button>
                    <button type="button" onclick="descargarPDF()" style="background-color: #dc3545; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin: 0 5px;">
                        📄 Descargar PDF
                    </button>
                    <button type="button" onclick="previsualizarPDF()" style="background-color: #fd7e14; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin: 0 5px;">
                        👁️ Previsualizar PDF
                    </button>
                    <button type="submit" style="background-color: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin: 0 5px;">
                        💾 Guardar en BD
                    </button>
                    <button type="button" onclick="limpiarFormulario()" style="background-color: #6c757d; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin: 0 5px;">
                        🗑️ Limpiar
                    </button>
                </div>
                
            </form>
        </div>
    </div>
</div>

<!-- Estilos para impresión -->
<style>
@media print {
    .no-print { display: none !important; }
    .acta-container { 
        background: white !important; 
        padding: 20px !important; 
        border-radius: 0 !important;
        box-shadow: none !important;
        margin: 0 !important;
    }
    body { margin: 0; padding: 0; }
    input { 
        border: none !important; 
        border-bottom: 1px solid #000 !important; 
        background: transparent !important;
    }
    table { page-break-inside: avoid; }
    tr { page-break-inside: avoid; page-break-after: auto; }
    .card { background: white !important; color: black !important; }
}

/* Estilos para el contenedor del acta */
.acta-container {
    font-family: 'Times New Roman', serif;
    line-height: 1.6;
    color: #000;
}

.acta-container input {
    font-family: inherit;
    font-size: inherit;
    color: inherit;
}
</style>

<script>
// Datos de la lista de mérito desde PHP
const docentesMerito = <?php echo json_encode($docentes_merito); ?>;

// Función para convertir mes en español
function mesEnEspanol(mes) {
    const meses = [
        'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio',
        'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'
    ];
    return meses[mes];
}

// Función para actualizar automáticamente fecha, hora y año
function actualizarFechaHoraActa() {
    const ahora = new Date();
    
    // Actualizar hora
    const hora = ahora.getHours().toString().padStart(2, '0');
    const minutos = ahora.getMinutes().toString().padStart(2, '0');
    const horaActual = hora + ':' + minutos;
    
    // Actualizar día
    const diaActual = ahora.getDate();
    
    // Actualizar mes en español
    const mesActual = mesEnEspanol(ahora.getMonth());
    
    // Actualizar año corto (últimos 2 dígitos)
    const añoCompleto = ahora.getFullYear();
    const añoCorto = añoCompleto.toString().substr(-2);
    
    // Actualizar elementos en el DOM
    const elementoHora = document.getElementById('horaActualActa');
    if (elementoHora) {
        elementoHora.textContent = horaActual;
    }
    
    const elementoDia = document.getElementById('diaActualActa');
    if (elementoDia) {
        elementoDia.textContent = diaActual;
    }
    
    const elementoMes = document.getElementById('mesActualActa');
    if (elementoMes) {
        elementoMes.textContent = mesActual;
    }
    
    const elementoAñoCorto = document.getElementById('añoCortoActa');
    if (elementoAñoCorto) {
        elementoAñoCorto.textContent = añoCorto;
    }
}

// Función para cargar la lista de mérito
function cargarListaMerito() {
    const tabla = document.getElementById('tablaDocentesActa');
    const filas = tabla.querySelectorAll('tr');
    
    // Limpiar tabla primero
    filas.forEach(fila => {
        fila.querySelectorAll('input').forEach(input => input.value = '');
    });
    
    // Llenar con datos ordenados por puntaje
    docentesMerito.forEach((docente, index) => {
        if (index < filas.length) {
            const inputs = filas[index].querySelectorAll('input');
            if (inputs.length >= 3) {
                inputs[0].value = `${docente.apellido}, ${docente.nombre}`;
                inputs[1].value = docente.dni;
                inputs[2].value = docente.punt_total || '0.00';
            }
        }
    });
    
    alert(`${docentesMerito.length} docentes cargados exitosamente, ordenados por puntaje`);
}

// Función mejorada para imprimir manteniendo los datos
function imprimirActa() {
    // Actualizar hora de finalización si está vacía
    const horaFinInput = document.querySelector('input[name="hora_finalizacion"]');
    if (horaFinInput && !horaFinInput.value.trim()) {
        const ahora = new Date();
        const horaFin = ahora.getHours().toString().padStart(2, '0') + ':' + 
                        ahora.getMinutes().toString().padStart(2, '0');
        horaFinInput.value = horaFin;
    }
    
    // Guardar datos del formulario antes de imprimir
    const formData = new FormData(document.getElementById('formActa'));
    
    // Imprimir
    window.print();
    
    // Los datos se mantienen automáticamente, no necesitamos recargar
    console.log('Impresión completada. Los datos se mantienen.');
}

// Nueva función para descargar como PDF usando html2canvas y jsPDF
async function descargarPDF() {
    try {
        // Mostrar loading
        const btnDescargar = event.target;
        const textoOriginal = btnDescargar.innerHTML;
        btnDescargar.innerHTML = '⏳ Generando PDF...';
        btnDescargar.disabled = true;
        
        // Actualizar hora de finalización si está vacía
        const horaFinInput = document.querySelector('input[name="hora_finalizacion"]');
        if (horaFinInput && !horaFinInput.value.trim()) {
            const ahora = new Date();
            const horaFin = ahora.getHours().toString().padStart(2, '0') + ':' + 
                            ahora.getMinutes().toString().padStart(2, '0');
            horaFinInput.value = horaFin;
        }
        
        const { jsPDF } = window.jspdf;
        const actaContainer = document.getElementById('acta-container');
        
        // Ocultar botones temporalmente
        const botonesNoImprimir = document.querySelectorAll('.no-print');
        botonesNoImprimir.forEach(btn => btn.style.display = 'none');
        
        // Configurar opciones para html2canvas
        const canvas = await html2canvas(actaContainer, {
            scale: 2, // Mayor calidad
            useCORS: true,
            allowTaint: true,
            backgroundColor: '#ffffff',
            width: actaContainer.scrollWidth,
            height: actaContainer.scrollHeight
        });
        
        // Mostrar botones nuevamente
        botonesNoImprimir.forEach(btn => btn.style.display = '');
        
        const imgData = canvas.toDataURL('image/png');
        
        // Crear PDF en tamaño A4
        const pdf = new jsPDF('p', 'mm', 'a4');
        const imgWidth = 210; // A4 width in mm
        const pageHeight = 295; // A4 height in mm
        const imgHeight = (canvas.height * imgWidth) / canvas.width;
        let heightLeft = imgHeight;
        let position = 0;
        
        // Agregar primera página
        pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
        heightLeft -= pageHeight;
        
        // Agregar páginas adicionales si es necesario
        while (heightLeft >= 0) {
            position = heightLeft - imgHeight;
            pdf.addPage();
            pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
            heightLeft -= pageHeight;
        }
        
        // Generar nombre del archivo
        const ahora = new Date();
        const fechaArchivo = ahora.toISOString().split('T')[0];
        const horaArchivo = ahora.getHours().toString().padStart(2, '0') + 
                           ahora.getMinutes().toString().padStart(2, '0');
        const nombreArchivo = `Acta_Evaluacion_${fechaArchivo}_${horaArchivo}.pdf`;
        
        // Descargar el PDF
        pdf.save(nombreArchivo);
        
        // Restaurar botón
        btnDescargar.innerHTML = textoOriginal;
        btnDescargar.disabled = false;
        
        console.log(`PDF descargado como: ${nombreArchivo}`);
        
    } catch (error) {
        console.error('Error al generar PDF:', error);
        alert('Error al generar el PDF. Por favor, intente nuevamente.');
        
        // Restaurar botón en caso de error
        const btnDescargar = event.target;
        btnDescargar.innerHTML = '📄 Descargar PDF';
        btnDescargar.disabled = false;
    }
}

// Nueva función para previsualizar el PDF
async function previsualizarPDF() {
    try {
        // Actualizar hora de finalización si está vacía
        const horaFinInput = document.querySelector('input[name="hora_finalizacion"]');
        if (horaFinInput && !horaFinInput.value.trim()) {
            const ahora = new Date();
            const horaFin = ahora.getHours().toString().padStart(2, '0') + ':' + 
                            ahora.getMinutes().toString().padStart(2, '0');
            horaFinInput.value = horaFin;
        }
        
        const { jsPDF } = window.jspdf;
        const actaContainer = document.getElementById('acta-container');
        
        // Ocultar botones temporalmente
        const botonesNoImprimir = document.querySelectorAll('.no-print');
        botonesNoImprimir.forEach(btn => btn.style.display = 'none');
        
        const canvas = await html2canvas(actaContainer, {
            scale: 2,
            useCORS: true,
            allowTaint: true,
            backgroundColor: '#ffffff'
        });
        
        // Mostrar botones nuevamente
        botonesNoImprimir.forEach(btn => btn.style.display = '');
        
        const imgData = canvas.toDataURL('image/png');
        const pdf = new jsPDF('p', 'mm', 'a4');
        const imgWidth = 210;
        const imgHeight = (canvas.height * imgWidth) / canvas.width;
        
        pdf.addImage(imgData, 'PNG', 0, 0, imgWidth, imgHeight);
        
        // Abrir en nueva ventana para previsualización
        const pdfBlob = pdf.output('blob');
        const pdfUrl = URL.createObjectURL(pdfBlob);
        window.open(pdfUrl, '_blank');
        
    } catch (error) {
        console.error('Error al previsualizar PDF:', error);
        alert('Error al generar la previsualización. Por favor, intente nuevamente.');
    }
}

// Función para ver la lista de mérito en nueva ventana
function verListaMerito() {
    const ventana = window.open('', '_blank', 'width=800,height=600,scrollbars=yes,resizable=yes');
    
    let contenido = `
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Lista de Mérito Completa</title>
        <style>
            body { font-family: Arial, sans-serif; padding: 20px; }
            table { width: 100%; border-collapse: collapse; margin: 20px 0; }
            th, td { border: 1px solid #000; padding: 8px; text-align: left; }
            th { background-color: #f0f0f0; font-weight: bold; }
            .text-center { text-align: center; }
            @media print { .no-print { display: none; } }
        </style>
    </head>
    <body>
        <h2 style="text-align: center; margin-bottom: 20px;">Lista de Mérito</h2>
        <div class="no-print" style="margin-bottom: 20px; text-align: center;">
            <button onclick="window.print()" style="background-color: #007bff; color: white; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer;">🖨️ Imprimir</button>
            <button onclick="window.close()" style="background-color: #6c757d; color: white; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; margin-left: 10px;">❌ Cerrar</button>
        </div>
        <table>
            <thead>
                <tr>
                    <th class="text-center">Orden</th>
                    <th>DNI</th>
                    <th>Apellido y Nombre</th>
                   <th class="text-center">Puntaje Total</th>
               </tr>
           </thead>
           <tbody>`;
   
   docentesMerito.forEach((docente, index) => {
       contenido += `
               <tr>
                   <td class="text-center">${index + 1}</td>
                   <td class="text-center">${docente.dni}</td>
                   <td>${docente.apellido}, ${docente.nombre}</td>
                   <td class="text-center">${docente.punt_total}</td>
               </tr>`;
   });
   
   contenido += `
           </tbody>
       </table>
       <p style="text-align: center; font-size: 12px; color: #666;">
           Total de docentes: ${docentesMerito.length} | 
           Generado el: ${new Date().toLocaleString('es-AR')}
       </p>
   </body>
   </html>`;
   
   ventana.document.write(contenido);
   ventana.document.close();
}

// Función para limpiar el formulario mejorada
function limpiarFormulario() {
   if (confirm('¿Está seguro que desea limpiar todos los campos?')) {
       document.getElementById('formActa').reset();
       
       // Mantener valores por defecto
       document.querySelector('input[name="num_resolucion"]').value = '1410';
       document.querySelector('input[name="fecha_resolucion"]').value = '07 May 2018';
       document.querySelector('input[name="ciudad"]').value = 'Caucete';
       
       // Recargar datos del tribunal con DNI
       document.querySelector('input[name="integrante1"]').value = '<?php echo htmlspecialchars($integrante1); ?>';
       document.querySelector('input[name="dni1"]').value = '<?php echo htmlspecialchars($dni1); ?>';
       document.querySelector('input[name="integrante2"]').value = '<?php echo htmlspecialchars($integrante2); ?>';
       document.querySelector('input[name="dni2"]').value = '<?php echo htmlspecialchars($dni2); ?>';
       document.querySelector('input[name="integrante3"]').value = '<?php echo htmlspecialchars($integrante3); ?>';
       document.querySelector('input[name="dni3"]').value = '<?php echo htmlspecialchars($dni3); ?>';
       
       // Limpiar tabla
       const tabla = document.getElementById('tablaDocentesActa');
       const filas = tabla.querySelectorAll('tr');
       filas.forEach(fila => {
           fila.querySelectorAll('input').forEach(input => input.value = '');
       });
       
       // Recargar fecha y hora después de limpiar
       actualizarFechaHoraActa();
       
       console.log('Formulario limpiado y datos por defecto restaurados');
   }
}

// Función para validar formulario antes del envío
function validarFormulario() {
   const camposRequeridos = [
       'local_reunion',
       'unidad_curricular', 
       'tecnicatura',
       'integrante1',
       'dni1',
       'integrante2', 
       'dni2',
       'integrante3',
       'dni3'
   ];
   
   let camposFaltantes = [];
   
   camposRequeridos.forEach(campo => {
       const elemento = document.querySelector(`input[name="${campo}"]`);
       if (elemento && !elemento.value.trim()) {
           camposFaltantes.push(campo.replace('_', ' '));
       }
   });
   
   if (camposFaltantes.length > 0) {
       alert(`Por favor complete los siguientes campos:\n- ${camposFaltantes.join('\n- ')}`);
       return false;
   }
   
   return true;
}

// Función para contar docentes con datos
function contarDocentesConDatos() {
   let contador = 0;
   const tabla = document.getElementById('tablaDocentesActa');
   const filas = tabla.querySelectorAll('tr');
   
   filas.forEach(fila => {
       const inputs = fila.querySelectorAll('input');
       if (inputs.length >= 3) {
           const docente = inputs[0].value.trim();
           const dni = inputs[1].value.trim();
           const puntaje = inputs[2].value.trim();
           
           if (docente || dni || puntaje) {
               contador++;
           }
       }
   });
   
   return contador;
}

// Función para exportar datos del acta como JSON
function exportarDatosJSON() {
   const formData = new FormData(document.getElementById('formActa'));
   const datos = {};
   
   // Convertir FormData a objeto
   for (let [key, value] of formData.entries()) {
       datos[key] = value;
   }
   
   // Agregar metadatos
   datos.metadata = {
       fecha_generacion: new Date().toISOString(),
       total_docentes: contarDocentesConDatos(),
       version: '1.0'
   };
   
   // Crear y descargar archivo JSON
   const dataStr = JSON.stringify(datos, null, 2);
   const dataBlob = new Blob([dataStr], {type: 'application/json'});
   const url = URL.createObjectURL(dataBlob);
   
   const link = document.createElement('a');
   link.href = url;
   link.download = `acta_datos_${new Date().toISOString().split('T')[0]}.json`;
   link.click();
   
   URL.revokeObjectURL(url);
}

// Actualizar cada minuto (60000 ms)
setInterval(actualizarFechaHoraActa, 60000);

// Inicialización cuando la página está lista
document.addEventListener('DOMContentLoaded', function() {
   actualizarFechaHoraActa();
   console.log(`Lista de mérito cargada automáticamente: ${docentesMerito.length} docentes`);
   
   if (docentesMerito.length > 0) {
       console.log('Los datos están pre-cargados en la tabla del acta');
   }
   
   // Agregar validación al formulario
   const form = document.getElementById('formActa');
   form.addEventListener('submit', function(e) {
       if (!validarFormulario()) {
           e.preventDefault();
       } else {
           // Actualizar hora de finalización automáticamente si está vacía
           const horaFinInput = document.querySelector('input[name="hora_finalizacion"]');
           if (horaFinInput && !horaFinInput.value.trim()) {
               const ahora = new Date();
               const horaFin = ahora.getHours().toString().padStart(2, '0') + ':' + 
                               ahora.getMinutes().toString().padStart(2, '0');
               horaFinInput.value = horaFin;
           }
       }
   });
   
   // Agregar eventos para autoguardado local (opcional)
   const inputs = form.querySelectorAll('input');
   inputs.forEach(input => {
       input.addEventListener('change', function() {
           // Guardar en localStorage para recuperación automática
           localStorage.setItem(`acta_${input.name}`, input.value);
       });
   });
   
   // Recuperar datos del localStorage al cargar
   inputs.forEach(input => {
       const savedValue = localStorage.getItem(`acta_${input.name}`);
       if (savedValue && !input.value) {
           input.value = savedValue;
       }
   });
   
   console.log('Sistema de actas inicializado correctamente');
});

// Función para limpiar localStorage
function limpiarAutoguardado() {
   const form = document.getElementById('formActa');
   const inputs = form.querySelectorAll('input');
   inputs.forEach(input => {
       localStorage.removeItem(`acta_${input.name}`);
   });
   console.log('Datos de autoguardado eliminados');
}

// Agregar función para verificar conexión antes de enviar
function verificarConexion() {
   return navigator.onLine;
}

// Función para mostrar información del acta
function mostrarInfoActa() {
   const totalDocentes = contarDocentesConDatos();
   const form = document.getElementById('formActa');
   const datosCompletos = validarFormulario();
   
   const info = `
INFORMACIÓN DEL ACTA:
- Docentes con datos: ${totalDocentes}
- Campos requeridos completos: ${datosCompletos ? 'Sí' : 'No'}
- Fecha actual: ${new Date().toLocaleString('es-AR')}
- Conexión: ${verificarConexion() ? 'Conectado' : 'Sin conexión'}
   `;
   
   alert(info);
}

// Función mejorada para el manejo de errores de red
function manejarErrorRed(error) {
   console.error('Error de red:', error);
   
   if (!verificarConexion()) {
       alert('Sin conexión a internet. Los datos se guardarán localmente.');
       // Aquí podrías implementar guardado offline
   } else {
       alert('Error de servidor. Por favor, intente nuevamente.');
   }
}

// Event listeners adicionales para mejor UX
document.addEventListener('keydown', function(e) {
   // Ctrl+S para guardar rápido
   if (e.ctrlKey && e.key === 's') {
       e.preventDefault();
       document.getElementById('formActa').submit();
   }
   
   // Ctrl+P para imprimir
   if (e.ctrlKey && e.key === 'p') {
       e.preventDefault();
       imprimirActa();
   }
   
   // F5 para actualizar hora
   if (e.key === 'F5') {
       e.preventDefault();
       actualizarFechaHoraActa();
   }
});

// Función para añadir marca de agua (opcional)
function añadirMarcaAgua() {
   const actaContainer = document.getElementById('acta-container');
   const marcaAgua = document.createElement('div');
   marcaAgua.style.cssText = `
       position: absolute;
       top: 50%;
       left: 50%;
       transform: translate(-50%, -50%) rotate(-45deg);
       font-size: 48px;
       color: rgba(0,0,0,0.1);
       pointer-events: none;
       z-index: 1;
       font-weight: bold;
   `;
   marcaAgua.textContent = 'BORRADOR';
   
   // Hacer el contenedor relativo para la marca de agua
   actaContainer.style.position = 'relative';
   actaContainer.appendChild(marcaAgua);
   
   return marcaAgua;
}

// Función para remover marca de agua
function removerMarcaAgua() {
   const marcaAgua = document.querySelector('div[style*="BORRADOR"]');
   if (marcaAgua) {
       marcaAgua.remove();
   }
}
</script>

<?php
// Cerrar conexión
mysqli_close($con);
?>