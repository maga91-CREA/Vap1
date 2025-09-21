<?php
include("conexion2.php");
$con=conectar();

$doc_id=$_POST['id'];
$cod_ins=$_POST['cod_ins'];
$apellido=$_POST['apellido'];
$nombre=$_POST['nombre'];
$dni=$_POST['dni'];
$puntaje=$_POST['puntaje'];

$respuesta ="";

if (($apellido !== "") && ($nombre !== "")) {
    
    // Obtener el último código generado
    $sql = "SELECT MAX(cod_ins) AS ultimo_codigo FROM docentes";
    $query = mysqli_query($con, $sql);
    $row = mysqli_fetch_assoc($query);
    $ultimo_codigo = $row["ultimo_codigo"];

    // Generar el nuevo código ----(año)--(mes)--(día)---(orden del día)
    $fecha_actual = date("Ymd");
    $numero_actual = substr($ultimo_codigo, -3);
    $nuevo_codigo = "I" . $fecha_actual . sprintf("%03d", $numero_actual + 1);
    $cod_ins=$nuevo_codigo;
    // Insertar el nuevo registro en la tabla "docentes"
    $sql = "INSERT INTO docentes VALUES('$doc_id','$cod_ins','$apellido','$nombre','$dni','$puntaje')";
    $query = mysqli_query($con, $sql);

    } else {
    
    echo 'Existen campos sin completar';
   
    }
  
    if($query){
        Header("Location: index.php#1");
        
    }else {
    }
?>