<?php
include("conexion2.php");
$con = conectar();

$id = $_GET['id'];

$sql = "SELECT * FROM tribunal WHERE id='$id'";
$query = mysqli_query($con, $sql);
$row = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Tribunal</title>
</head>
<body>
    <h2>Editar miembro del tribunal</h2>
    <form action="actualizar_tribunal.php" method="POST">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">

        <input type="text" name="apellido" value="<?= $row['apellido'] ?>" required>
        <input type="text" name="nombre" value="<?= $row['nombre'] ?>" required>
        <input type="text" name="dni" value="<?= $row['dni'] ?>" required>

        <select name="cargo" required>
            <option value="">Seleccione cargo</option>
            <option value="Presidente" <?= $row['cargo'] == 'Presidente' ? 'selected' : '' ?>>Presidente</option>
            <option value="Vocal 1" <?= $row['cargo'] == 'Vocal 1' ? 'selected' : '' ?>>Vocal 1</option>
            <option value="Vocal 2" <?= $row['cargo'] == 'Vocal 2' ? 'selected' : '' ?>>Vocal 2</option>
            <option value="Suplente" <?= $row['cargo'] == 'Suplente' ? 'selected' : '' ?>>Suplente</option>
        </select>

        <input type="text" name="materia" value="<?= $row['materia'] ?>" required>

        <button type="submit">Actualizar</button>
    </form>
</body>
</html>
