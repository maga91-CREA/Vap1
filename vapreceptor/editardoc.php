<?php 
include("conexion2.php");
$con = conectar();

// Verificamos que venga el ID por GET
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Hacemos la consulta
    $sql = "SELECT * FROM docentes WHERE id_docente = '$id'";
    $query = mysqli_query($con, $sql);

    // Verificamos que haya resultado
    if ($query && mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);
    } else {
        echo "No se encontró el docente con ID: $id";
        exit;
    }
} else {
    echo "ID no especificado.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Docente</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5">
        <form action="update.php" method="POST">
            <input type="hidden" name="id_docente" value="<?php echo $row['id_docente']; ?>">
            
            <input type="text" class="form-control mb-3" name="dni" placeholder="Dni" value="<?php echo $row['dni']; ?>">
            <input type="text" class="form-control mb-3" name="nombre" placeholder="Nombres" value="<?php echo $row['nombre']; ?>">
            <input type="text" class="form-control mb-3" name="apellido" placeholder="Apellidos" value="<?php echo $row['apellido']; ?>">
            
            <input type="submit" class="btn btn-primary btn-block" value="Guardar">
        </form>
    </div>
</body>
</html>
