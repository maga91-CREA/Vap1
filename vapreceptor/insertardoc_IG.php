<?php
include("conexion2.php");
$con=conectar();

$doc_id=$_POST['id_docente'];
$apellido=$_POST['apellido'];
$nombre=$_POST['nombre'];
$dni=$_POST['dni'];
$puntaje=$_POST['punt_total'];

$respuesta ="";

if (($apellido !== "") && ($nombre !== "")) {
    
    // Obtener el último código generado para la fecha actual
    $fecha_actual = "20240611"; //date("Ymd");
    $sql = "SELECT cod_ins FROM docentes WHERE cod_ins LIKE '$fecha_actual%' ORDER BY cod_ins DESC LIMIT 1";
    $query = mysqli_query($con, $sql);
    $row = mysqli_fetch_assoc($query);

    if ($row) {
        // Si hay un código existente para la fecha actual, incrementar el número de orden
        $ultimo_numero = intval(substr($row['cod_ins'], -3));
        $nuevo_numero = sprintf("%03d", $ultimo_numero + 1);
        $nuevo_codigo = $fecha_actual . $nuevo_numero;
    } else {
        // Si no hay códigos existentes para la fecha actual, empezar desde 1
        $nuevo_codigo = $fecha_actual . "001";
    }

    // Insertar el nuevo registro en la tabla "docentes"
    $sql = "INSERT INTO docentes (cod_ins, apellido, nombre, dni, puntaje) 
            VALUES ('$nuevo_codigo', '$apellido', '$nombre', '$dni', '$puntaje')";
    $query = mysqli_query($con, $sql);

    if ($query) {
        header("Location: index.php#1");
    } else {
        // Manejar errores aquí si es necesario
    }
} else {
    echo 'Existen campos sin completar';
}
?>
