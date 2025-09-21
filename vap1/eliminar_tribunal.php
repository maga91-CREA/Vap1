<?php
include("conexion2.php");
$con = conectar();

$id = $_GET['id'];

$sql = "DELETE FROM tribunal WHERE id='$id'";
$query = mysqli_query($con, $sql);

if ($query) {
    header("Location: index.php#2");
} else {
    echo "Error al eliminar tribunal.";
}
?>
