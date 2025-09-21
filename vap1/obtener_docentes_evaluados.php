<?php
require_once 'conexion2.php';

// Consulta SQL forzando el orden numérico de mayor a menor
$sql = "SELECT p.cod_ins, d.dni, d.nombre, d.apellido, p.punt_total
        FROM planilla_c p
        INNER JOIN docentes d ON p.id_docente = d.id_docente
        ORDER BY CAST(p.punt_total AS DECIMAL(10,2)) DESC";

$query = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Docentes Evaluados</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Docentes Evaluados</h2>

    <table id="tablaDocentes" class="table table-striped table-bordered table-hover">
        <thead class="table-success text-center">
            <tr>
                <th>Inscripción</th>
                <th>DNI</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Puntaje Total</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($query)): ?>
            <tr>
                <td class="text-center"><?php echo $row['cod_ins']; ?></td>
                <td class="text-center"><?php echo $row['dni']; ?></td>
                <td><?php echo $row['nombre']; ?></td>
                <td><?php echo $row['apellido']; ?></td>
                <td class="text-center"><?php echo $row['punt_total']; ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#tablaDocentes').DataTable({
        // Forzamos a ordenar por la columna de Puntaje Total (índice 4) de mayor a menor
        "order": [[4, "desc"]],
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
        }
    });
});
</script>

</body>
</html>
