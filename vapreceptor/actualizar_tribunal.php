<?php
include("conexion2.php");
$con = conectar();

$id = $_POST['id'];
$apellido = $_POST['apellido'];
$nombre = $_POST['nombre'];
$dni = $_POST['dni'];
$cargo = $_POST['cargo'];
$materia = $_POST['materia'];

$sql = "UPDATE tribunal SET 
            apellido='$apellido',
            nombre='$nombre',
            dni='$dni',
            cargo='$cargo',
            materia='$materia'
        WHERE id='$id'";

$query = mysqli_query($con, $sql);

if ($query) {
    header("Location: index.php#2");
} else {
    echo "Error al actualizar tribunal.";
}
?>
