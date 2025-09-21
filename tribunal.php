<style>
/* === ESTILOS PARA EL CARTEL DE TRIBUNAL SELECCIONADO === */
#tribunal-seleccionado {
    position: fixed;
    top: 240px;
    right: 40px;
    background:rgb(78, 78, 88);
    color: #fff;
    padding: 15px;
    border-radius: 8px;
    z-index: 1000;
    display: none;
    font-weight: bold;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    line-height: 1.4;
    max-width: 300px;
    word-wrap: break-word;
}
</style>

<h2 class="mb-4">Tribunal docente</h2>
<div id="tribunal-seleccionado"></div>

<script>
function abrirSelectorTribunal() {
    document.getElementById('modalTribunal').style.display = 'block';
    document.getElementById('fondoOscuro').style.display = 'block';
}

function cerrarSelectorTribunal() {
    document.getElementById('modalTribunal').style.display = 'none';
    document.getElementById('fondoOscuro').style.display = 'none';
}

function limitarSeleccion(checkbox) {
    const seleccionados = document.querySelectorAll('#listaTribunal input[type="checkbox"]:checked');
    if (seleccionados.length > 4) {
        checkbox.checked = false;
        alert("Solo podés seleccionar hasta 4 docentes.");
    }
}

function confirmarTribunal() {
    const seleccionados = document.querySelectorAll('#listaTribunal input[type="checkbox"]:checked');
    if (seleccionados.length === 0) {
        alert("Debes seleccionar al menos un docente del tribunal.");
        return;
    }

    // Limpiar campos ocultos
    for (let i = 1; i <= 4; i++) {
        document.getElementById(`tribunal_${i}`).value = '';
    }

    let nombres = [];
    seleccionados.forEach((check, index) => {
        if (index < 4) {
            document.getElementById(`tribunal_${index + 1}`).value = check.value;
            nombres.push(`${check.dataset.apellido}`);
        }
    });

    const cartel = document.getElementById('tribunal-seleccionado');
    cartel.innerHTML = `Tribunal:<br>${nombres.map(n => `<span style='color:#fff; display:block;'>${n}</span>`).join('')}`;
    cartel.style.display = 'block';

    cerrarSelectorTribunal();
}
</script>

<!-- FORMULARIO -->
<form action="agregar_tribunal.php" method="POST" class="row g-3 mb-4">
    <input type="hidden" name="tribunal_1" id="tribunal_1">
    <input type="hidden" name="tribunal_2" id="tribunal_2">
    <input type="hidden" name="tribunal_3" id="tribunal_3">
    <input type="hidden" name="tribunal_4" id="tribunal_4">

    <div class="col-md-4">
        <label class="form-label">Apellido</label>
        <input type="text" name="apellido" class="form-control" placeholder="Apellido" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control" placeholder="Nombre" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">DNI</label>
        <input type="text" name="dni" class="form-control" placeholder="DNI" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Cargo</label>
        <select name="cargo" class="form-select" required>
            <option value="">Seleccione cargo</option>
            <option value="Especialista">Especialista</option>
            <option value="Externo">Externo</option>
            <option value="Suplente 1">Suplente 1</option>
            <option value="Suplente 2">Suplente 2</option>
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Materia</label>
        <input type="text" name="materia" class="form-control" placeholder="Materia" required>
    </div>
    <div class="col-12 text-end">
        <button type="submit" class="btn btn-success px-4">Agregar al tribunal</button>
    </div>
</form>

<!-- TABLA DE TRIBUNAL -->
<?php
    $sqlTribunal = "SELECT * FROM tribunal ORDER BY id DESC";
    $queryTribunal = mysqli_query($con, $sqlTribunal);
?>

<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>Apellido</th>
                <th>Nombre</th>
                <th>DNI</th>
                <th>Cargo</th>
                <th>Materia</th>
                <th class="text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_array($queryTribunal)) { ?>
            <tr>
                <td><?= $row['apellido'] ?></td>
                <td><?= $row['nombre'] ?></td>
                <td><?= $row['dni'] ?></td>
                <td><?= $row['cargo'] ?></td>
                <td><?= $row['materia'] ?></td>
                <td class="acciones">
                    <a href="editar_tribunal.php?id=<?= $row['id'] ?>" class="editar-btn">Editar</a>
                    <a href="eliminar_tribunal.php?id=<?= $row['id'] ?>" class="eliminar-btn">Eliminar</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>



<!-- FONDO OSCURO -->
<div id="fondoOscuro" onclick="cerrarSelectorTribunal()"></div>

<!-- MODAL DE SELECCIÓN DE TRIBUNAL -->
<div id="modalTribunal">
    <h4 style="margin-bottom: 15px;">Seleccionar Tribunal</h4>
    <div id="listaTribunal">
        <?php 
        $sqlTribunal2 = "SELECT * FROM tribunal ORDER BY apellido, nombre";
        $queryTribunal2 = mysqli_query($con, $sqlTribunal2);
        while($row = mysqli_fetch_array($queryTribunal2)) { ?>
        <div>
            <label>
                <input type="checkbox" 
                       value="<?= $row['id'] ?>" 
                       data-apellido="<?= $row['apellido'] ?>, <?= $row['nombre'] ?>"
                       onchange="limitarSeleccion(this)">
                <strong><?= $row['apellido'] ?>, <?= $row['nombre'] ?></strong> - <?= $row['cargo'] ?> (<?= $row['materia'] ?>)
            </label>
        </div>
        <?php } ?>
    </div>
    <div style="text-align: right; margin-top: 15px;">
        <button type="button" onclick="cerrarSelectorTribunal()" class="btn btn-secondary">Cancelar</button>
        <button type="button" onclick="confirmarTribunal()" class="btn btn-success">Confirmar Selección</button>
    </div>
</div>
