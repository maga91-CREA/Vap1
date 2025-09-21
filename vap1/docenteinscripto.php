<div style="text-align: center;">           				
                        <div class="row">
                            <div class="col-md-3">
                             <!--<h2>DOCENTES</h2>-->
                             <h2 style="text-align: left;">Ingrese datos</h2>
                            <form action="insertardoc.php" method="POST">            
                                <input type="text" class="form-control mb-3" name="apellido" placeholder="Apellido">
                                <input type="text" class="form-control mb-3" name="nombre" placeholder="Nombre">
                                <input type="text" class="form-control mb-3" name="dni" placeholder="DNI">
                                <!--<input type="submit" class="btn btn-success">-->
                                <input type="submit" class="btn enviar-btn" value="Enviar">                    
                            </form>
                            </div>	
                        <div class="col-md-8">
                        <table class="table mt-3" id="mitabla" width="110%">
                        <thead class="table-success table-striped">
                            <tr>
                                <th>Inscripción</th>
                                <th>Apellido</th>
                                <th>Nombre</th>
                                <th>DNI</th>
                                <th></th>
                                <th></th>
                                <th>Puntaje</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $row = 0;   
                                while($row=mysqli_fetch_array($query))
                                {
                                    
                            ?>
                                <tr>
                                    <td><?php echo $row['cod_ins']?></td>
                                    <td><?php echo $row['apellido']?></td>
                                    <td><?php echo $row['nombre']?></td>
                                    <td><?php echo $row['dni']?></td>
                                    <th><a href="editardoc.php?id=<?php echo $row['id_docente'] ?>" class="btn editar-btn">Editar</a></th>
                                    <!--<th><a href="eliminardoc.php?id=<?php echo $row['id_docente'] ?>" class="btn eliminar-btn">Eliminar</a></th>-->
                                    <th><a href="#" onclick="return confirmarEliminacion(<?php echo $row['id_docente'] ?>);" class="btn eliminar-btn">Eliminar</a></th>
                                    <!--<th><a href="index1.php#3" class="btn evaluar-btn">Evaluar</a></th>-->
                                    <th>
<?php
if ($row['punt_total'] == null || $row['punt_total'] == '' || $row['punt_total'] == '0.000') {
    echo '<a href="#3" onclick="seleccionarDocente('.$row['id_docente'].', \''.$row['nombre'].'\', \''.$row['apellido'].'\')" class="btn evaluar-btn">Evaluar</a>';
} else {
    echo $row['puntaje'];
}
?>
</th>
                                    </th>
                                </tr>