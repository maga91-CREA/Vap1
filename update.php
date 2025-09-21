<?php
include("conexion2.php");
$con = conectar();

$cod_docente = $_POST['id_docente'];
$dni = $_POST['dni'];
$nombres = $_POST['nombre'];
$apellidos = $_POST['apellido'];

$sql = "UPDATE docentes SET dni='$dni', nombre='$nombres', apellido='$apellidos' WHERE id_docente='$cod_docente'";
$query = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Actualización</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <?php if ($query): ?>
            <div class="alert alert-success">
                <h4 class="alert-heading">¡Docente actualizado correctamente!</h4>
                <p>Los datos fueron modificados con éxito.</p>
                <hr>
                <a href="index.php#1" class="btn btn-primary">Volver al listado</a>
            </div>
        <?php else: ?>
            <div class="alert alert-danger">
                <h4 class="alert-heading">Error al actualizar</h4>
                <p><?php echo mysqli_error($con); ?></p>
                <a href="index.php" class="btn btn-secondary">Volver al listado</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
