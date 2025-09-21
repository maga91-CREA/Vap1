<?php
include("conexion2.php");
$con = conectar();

$apellido = $_POST['apellido'];
$nombre = $_POST['nombre'];
$dni = $_POST['dni'];
$cargo = $_POST['cargo'];
$materia = $_POST['materia'];

$sql = "INSERT INTO tribunal (apellido, nombre, dni, cargo, materia) 
        VALUES ('$apellido', '$nombre', '$dni', '$cargo', '$materia')";

$query = mysqli_query($con, $sql);

if ($query) {
    header("Location: index.php#2");
} else {
    echo "Error al guardar tribunal.";
}
?>
