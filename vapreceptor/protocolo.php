<?php
// Procesar la selección del protocolo
if (isset($_POST['protocolo'])) {
    $protocolo = $_POST['protocolo'];

    if ($protocolo == "vap1") {
        echo "<script>window.location.href='/vap1/index.php';</script>";
        exit();
    } elseif ($protocolo == "vapreceptor") {
        echo "<script>window.location.href='/vapreceptor/index.php';</script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario para CRUD Protocolos</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow p-4">
            <h3 class="mb-4">Formulario para CRUD Protocolos</h3>

            <form method="post" action="">
                <label for="protocolo" class="form-label">Seleccionar protocolo:</label>
                <select name="protocolo" id="protocolo" class="form-control" required>
                    <option value="">-- Seleccionar --</option>
                    <option value="vap1">VAP Docente </option>
                    <option value="vapreceptor">VAP Preceptor</option>
                </select>
                <br>
                <button type="submit" class="btn btn-primary">Ingresar</button>
            </form>
        </div>
    </div>

</body>
</html>
