<?php
require_once 'conexion2.php';
$con = conectar(); // Llamamos a la función para crear la conexión

// Consulta de docentes ordenados con información del tribunal
$sql = "SELECT d.dni, d.apellido, d.nombre, p.punt_total,
               GROUP_CONCAT(CONCAT(t.nombre, ' ', t.apellido) SEPARATOR '<br>') as tribunal_info
        FROM planilla_c p
        INNER JOIN docentes d ON p.id_docente = d.id_docente
        CROSS JOIN tribunal t
        GROUP BY d.dni, d.apellido, d.nombre, p.punt_total
        ORDER BY CAST(p.punt_total AS DECIMAL(10,2)) DESC";
$query = mysqli_query($con, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Mérito</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">

    <!-- Ajuste para que no se superponga el menú -->
    <style>
        body {
            padding-top: 120px; /* Ajusta este valor según la altura de tu menú */
        }
        .tribunal-info {
            font-size: 0.85em;
            color: #666;
            font-style: italic;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Lista de Mérito</h2>

    <!-- Lista de mérito con tribunal integrado -->
    <table id="tablaMerito" class="table table-striped table-bordered table-hover">
        <thead class="table-primary text-center">
            <tr>
                <th>DNI</th>
                <th>Apellido</th>
                <th>Nombre</th>
                <th>Puntaje Total</th>
                <th>Tribunal Evaluador</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($query)): ?>
            <tr>
                <td class="text-center"><?php echo $row['dni']; ?></td>
                <td><?php echo $row['apellido']; ?></td>
                <td><?php echo $row['nombre']; ?></td>
                <td class="text-center"><?php echo $row['punt_total']; ?></td>
                <td class="tribunal-info"><?php echo $row['tribunal_info']; ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- Botones de exportación -->
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

<script>
$(document).ready(function() {
    $('#tablaMerito').DataTable({
        "order": [[3, "desc"]],
        dom: 'Bfrtip',
        buttons: [
            { 
                extend: 'excelHtml5', 
                text: 'Exportar a Excel', 
                className: 'btn btn-success',
                title: 'Lista de Mérito'
            },
            { 
                extend: 'pdfHtml5', 
                text: 'Exportar a PDF', 
                className: 'btn btn-danger',
                title: 'Lista de Mérito'
            },
            { 
                extend: 'print', 
                text: 'Imprimir', 
                className: 'btn btn-primary',
                title: 'Lista de Mérito'
            }
        ],
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
        },
        "columnDefs": [
            {
                "targets": 4, // Columna del tribunal
                "width": "30%"
            }
        ]
    });
});
</script>
</body>
</html>