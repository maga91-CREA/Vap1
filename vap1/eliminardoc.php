<?php

include("conexion2.php");
$con=conectar();

$doc_id=$_GET['id'];

$sql="DELETE FROM docentes  WHERE id_docente='$doc_id'";
$query=mysqli_query($con,$sql);

    if($query){
        Header("Location: index.php#1");
    }
?>