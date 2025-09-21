
<?php
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_nombre = "vapexpo";

$enlace = mysqli_connect($db_host, $db_user, $db_pass, $db_nombre);
if (!$enlace) {
    die("<div class='alert alert-danger'>Error: No se pudo conectar a la base de datos $db_nombre.</div>");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_docente = $_POST["id_docente"] ?? '';
    $fecha = $_POST["fecha"] ?? '';
    $puntaje_total = $_POST["puntaje_total"] ?? '';

    $errores = [];

    if (empty($id_docente)) $errores[] = "Debe seleccionar un docente.";
    if (empty($fecha)) $errores[] = "La fecha es requerida.";
    if (!is_numeric($puntaje_total) || $puntaje_total < 0) $errores[] = "El puntaje debe ser un número válido.";

    if (count($errores) > 0) {
        echo "<div class='alert alert-danger'><ul>";
        foreach ($errores as $e) echo "<li>$e</li>";
        echo "</ul></div><a href='index1.php#3' class='btn btn-secondary'>Volver</a>";
        exit();
    }

    $fechaActual = date('Ymd');
    $prefijo = 'I' . $fechaActual;
    $query = "SELECT COUNT(*) AS cantidad FROM planilla_c WHERE cod_ins LIKE '$prefijo%'";
    $resultado = mysqli_query($enlace, $query);
    $contador = 1;
    if ($resultado && $fila = mysqli_fetch_assoc($resultado)) {
        $contador = $fila['cantidad'] + 1;
    }

    $codigoInscripcion = $prefijo . str_pad($contador, 3, '0', STR_PAD_LEFT);

    $stmt = mysqli_prepare($enlace, "INSERT INTO planilla_c (id_docente, fecha, punt_total, cod_ins) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "isds", $id_docente, $fecha, $puntaje_total, $codigoInscripcion);

    if (mysqli_stmt_execute($stmt)) {
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <title>Evaluación Guardada</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
        </head>
        <body class="bg-light">
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card shadow">
                        <div class="card-header bg-success text-white">
                            <h4 class="mb-0">¡Evaluación guardada correctamente!</h4>
                        </div>
                        <div class="card-body">
                            <p><strong>Puntaje total:</strong> <?= htmlspecialchars($puntaje_total) ?></p>
                            <p><strong>Fecha:</strong> <?= htmlspecialchars($fecha) ?></p>
                            <p><strong>Código inscripción:</strong> <?= htmlspecialchars($codigoInscripcion) ?></p>
                            <a href="index.php#1" class="btn btn-primary">Volver a la lista de docentes</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </body>
        </html>
        <?php
    } else {
        echo "<div class='alert alert-danger'>Error al guardar: " . mysqli_error($enlace) . "</div>";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($enlace);
}
?>
