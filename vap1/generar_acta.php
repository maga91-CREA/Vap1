<?php
// Configurar zona horaria para Argentina
date_default_timezone_set('America/Argentina/Buenos_Aires');

// Conexión a la base de datos
require_once 'conexion2.php';
$con = conectar();

// Función para validar y limpiar datos
function limpiarDato($dato) {
    return isset($dato) ? trim($dato) : '';
}

// Función para registrar log de actividad
function registrarLog($con, $accion, $detalles = '') {
    $sql_log = "INSERT INTO logs_actas (accion, detalles, fecha_hora, ip_usuario) VALUES (?, ?, NOW(), ?)";
    $stmt = mysqli_prepare($con, $sql_log);
    if ($stmt) {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        mysqli_stmt_bind_param($stmt, "sss", $accion, $detalles, $ip);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

// Inicializar variables para evitar errores
$carga1 = 'Presidente';
$carga2 = 'Vocal';
$carga3 = 'Vocal';

// Verificar si se enviaron datos por POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    try {
        // Validar datos obligatorios
        $camposObligatorios = ['local_reunion', 'unidad_curricular', 'tecnicatura'];
        $camposFaltantes = [];
        
        foreach ($camposObligatorios as $campo) {
            if (empty($_POST[$campo])) {
                $camposFaltantes[] = $campo;
            }
        }
        
        if (!empty($camposFaltantes)) {
            throw new Exception("Faltan campos obligatorios: " . implode(', ', $camposFaltantes));
        }
        
        // Obtener datos del formulario con validación
        $num_resolucion = limpiarDato($_POST['num_resolucion']) ?: '1410';
        $fecha_resolucion = limpiarDato($_POST['fecha_resolucion']) ?: '07 May 2018';
        $ciudad = limpiarDato($_POST['ciudad']) ?: 'Caucete';
        $local_reunion = limpiarDato($_POST['local_reunion']);
        $unidad_curricular = limpiarDato($_POST['unidad_curricular']);
        $tecnicatura = limpiarDato($_POST['tecnicatura']);
        $hora_finalizacion = limpiarDato($_POST['hora_finalizacion']);
        
        // Si no hay hora de finalización, usar la actual
        if (empty($hora_finalizacion)) {
            $hora_finalizacion = date('H:i');
        }
        
        // Datos del tribunal
        $integrante1 = limpiarDato($_POST['integrante1']);
        $dni1 = limpiarDato($_POST['dni1']);
        $integrante2 = limpiarDato($_POST['integrante2']);
        $dni2 = limpiarDato($_POST['dni2']);
        $integrante3 = limpiarDato($_POST['integrante3']);
        $dni3 = limpiarDato($_POST['dni3']);
        
        // Obtener información del tribunal de la BD para definir cargo
        $sql_tribunal = "SELECT apellido, nombre, cargo, dni 
                         FROM tribunal 
                         WHERE materia = 'Practica Profesionalizante 2'
                         ORDER BY id LIMIT 3";
        
        $query_tribunal = mysqli_query($con, $sql_tribunal);
        $tribunal_bd = [];
        
        if ($query_tribunal && mysqli_num_rows($query_tribunal) > 0) {
            while($row = mysqli_fetch_assoc($query_tribunal)) {
                $tribunal_bd[] = $row;
            }
            
            // Asignar cargos basados en los datos de la BD
            $carga1 = isset($tribunal_bd[0]['cargo']) ? $tribunal_bd[0]['cargo'] : 'Presidente';
            $carga2 = isset($tribunal_bd[1]['cargo']) ? $tribunal_bd[1]['cargo'] : 'Vocal';  
            $carga3 = isset($tribunal_bd[2]['cargo']) ? $tribunal_bd[2]['cargo'] : 'Vocal';
        }
        
        // Comenzar transacción
        mysqli_autocommit($con, FALSE);
        
        // Insertar acta principal
        $sql_acta = "INSERT INTO actas (
                        num_resolucion, 
                        ciudad, 
                        local_reunion, 
                        unidad_curricular, 
                        tecnicatura, 
                        integrante1, 
                        dni1, 
                        cargo1,
                        integrante2, 
                        dni2, 
                        cargo2,
                        integrante3, 
                        dni3, 
                        cargo3,
                        hora_finalizacion, 
                        creado_en,
                        estado
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), 'activa')";
        
        $stmt = mysqli_prepare($con, $sql_acta);
        
        if (!$stmt) {
            throw new Exception("Error al preparar consulta del acta: " . mysqli_error($con));
        }
        
        mysqli_stmt_bind_param($stmt, "sssssssssssssss", 
            $num_resolucion, $ciudad, $local_reunion, 
            $unidad_curricular, $tecnicatura, $integrante1, $dni1, $carga1,
            $integrante2, $dni2, $carga2, $integrante3, $dni3, $carga3, 
            $hora_finalizacion
        );
        
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Error al insertar el acta: " . mysqli_stmt_error($stmt));
        }
        
        $id_acta = mysqli_insert_id($con);
        mysqli_stmt_close($stmt);
        
        // Procesar lista de mérito
        $lista_merito = [];
        $docentes_insertados = 0;
        
        for ($i = 1; $i <= 100; $i++) { // Aumentado para capturar más datos
            $docente = limpiarDato($_POST["docente_$i"] ?? '');
            $dni_docente = limpiarDato($_POST["dni_docente_$i"] ?? '');
            $puntaje = limpiarDato($_POST["puntaje_$i"] ?? '');
            
            // Solo agregar si hay datos significativos
            if (!empty($docente) || !empty($dni_docente) || !empty($puntaje)) {
                $lista_merito[] = [
                    'orden' => $i,
                    'docente' => $docente,
                    'dni' => $dni_docente,
                    'puntaje' => $puntaje
                ];
                
                // También insertar en tabla separada para consultas futuras
                if (!empty($docente) && !empty($dni_docente)) {
                    $sql_detalle = "INSERT INTO actas_detalle (id_acta, orden_merito, docente, dni, puntaje, creado_en) 
                                   VALUES (?, ?, ?, ?, ?, NOW())";
                    $stmt_detalle = mysqli_prepare($con, $sql_detalle);
                    if ($stmt_detalle) {
                        mysqli_stmt_bind_param($stmt_detalle, "iisss", 
                            $id_acta, $i, $docente, $dni_docente, $puntaje);
                        mysqli_stmt_execute($stmt_detalle);
                        mysqli_stmt_close($stmt_detalle);
                        $docentes_insertados++;
                    }
                }
            }
        }
        
        // Actualizar el acta con la lista de mérito en formato JSON
        if (!empty($lista_merito)) {
            $lista_json = json_encode($lista_merito, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            $sql_update = "UPDATE actas SET 
                          contenido_acta = ?,
                          total_docentes = ?,
                          actualizado_en = NOW()
                          WHERE id_acta = ?";
            $stmt_update = mysqli_prepare($con, $sql_update);
            if ($stmt_update) {
                mysqli_stmt_bind_param($stmt_update, "sii", $lista_json, $docentes_insertados, $id_acta);
                if (!mysqli_stmt_execute($stmt_update)) {
                    throw new Exception("Error al actualizar contenido del acta: " . mysqli_stmt_error($stmt_update));
                }
                mysqli_stmt_close($stmt_update);
            }
        }
        
        // Confirmar transacción
        mysqli_commit($con);
        
        // Registrar log exitoso
        registrarLog($con, 'ACTA_CREADA', "ID: $id_acta, Docentes: $docentes_insertados, Unidad: $unidad_curricular");
        
        // Respuesta exitosa con más información
        echo "<script>
            const info = {
                id_acta: $id_acta,
                docentes: $docentes_insertados,
                unidad_curricular: '$unidad_curricular',
                tecnicatura: '$tecnicatura',
                fecha: '" . date('d/m/Y H:i') . "'
            };
            
            alert('✅ ACTA GUARDADA EXITOSAMENTE\\n\\n' +
                  'ID del Acta: ' + info.id_acta + '\\n' +
                  'Docentes registrados: ' + info.docentes + '\\n' +
                  'Unidad Curricular: ' + info.unidad_curricular + '\\n' +
                  'Tecnicatura: ' + info.tecnicatura + '\\n' +
                  'Fecha: ' + info.fecha);
            
            // Opción para generar PDF automáticamente
            if (confirm('¿Desea descargar el acta en PDF ahora?')) {
                history.back();
                setTimeout(() => {
                    if (typeof descargarPDF === 'function') {
                        descargarPDF();
                    }
                }, 1000);
            } else {
                history.back();
            }
        </script>";
        
    } catch (Exception $e) {
        // Revertir transacción en caso de error
        mysqli_rollback($con);
        
        // Registrar log de error
        registrarLog($con, 'ERROR_ACTA', $e->getMessage());
        
        echo "<script>
            alert('❌ ERROR AL GUARDAR EL ACTA\\n\\n" . addslashes($e->getMessage()) . "\\n\\nPor favor, verifique los datos e intente nuevamente.');
            history.back();
        </script>";
    }
    
} else {
    // Si no es POST, redireccionar
    echo "<script>
        alert('⚠️ Acceso no válido. Por favor, use el formulario para generar actas.');
        history.back();
    </script>";
}

// Cerrar conexión
mysqli_close($con);
?>