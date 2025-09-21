<?php
    include("conexion2.php");
    $con=conectar();

    $sql="SELECT * FROM docentes ORDER BY cod_ins DESC";
    $query=mysqli_query($con,$sql);

    //$query = "SELECT * FROM tabla ORDER BY cod_ins DESC";
    //$result = mysqli_query($conn, $query);
    


?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
	<link href="estilos1.css" rel="stylesheet" type="text/css">
	<link rel="stylesheet" href="estilos.css">
	<link rel="stylesheet" href="estilos1.css">
	<link rel="stylesheet" type="text/css" href="styles_<?php echo time(); ?>.css">
	<link href="css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet"/>
        
	
	<title>Slider Nav</title>
	<style>
        /* Agrega estilos CSS aquí */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Roboto', sans-serif;
        }

        #menu {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
        }

        .secciones {
            margin-top: 60px; /* Ajusta este valor según la altura del menú */
        }

        .seccion {
            padding-top: 30px;
            margin-bottom: 30px;
        }

        .card {
            background-color: #f9f9f9;
            padding: 60px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);   
            width: 120%; 
        }

        .tabla {
            width: 100%;
            border-collapse: collapse;
        }

        .tabla th,
        .tabla td {
            border: 1px solid #e03131;
            padding: 8px;
            text-align: center;
        }

        .tabla th {
            background-color: #f2f2f2;
        }
        
        .enviar-btn {
  background-color: rgba(0,0,0,0.9); /* Color de fondo transparente */
  color: #fff; /* Color del texto */
  border: none;
  padding: 10px 20px 7px 40px; /* Ajusta el padding izquierdo */
  font-size: 16px;
  border-radius: 25px; /* Redondear las esquinas */
  cursor: pointer;
  background-image: url(''); /* Ruta de la imagen */
  background-repeat: no-repeat;
  background-position: 10px center; /* Posición de la imagen */
}
.enviar-btn:hover {
            background-color: #3e8e41; /* Color de hover */
        }

.editar-btn {
  background-color: #808080; /* Color de fondo transparente */
  color: #fff; /* Color del texto */
  border: none;
  padding: 10px 20px 7px 40px; /* Ajusta el padding izquierdo */
  font-size: 16px;
  border-radius: 25px; /* Redondear las esquinas */
  cursor: pointer;
  background-image: url(''); /* Ruta de la imagen */
  background-repeat: no-repeat;
  background-position: 10px center; /* Posición de la imagen */
  text-align: center;
}
    .editar-btn:hover {
            background-color: #3e8e41; /* Color de hover */
        }
.eliminar-btn {
  background-color: #e4605e; /* Color de fondo transparente */
  color: #fff; /* Color del texto */
  border: none;
  padding: 10px 20px 7px 40px; /* Ajusta el padding izquierdo */
  font-size: 16px;
  border-radius: 25px; /* Redondear las esquinas */
  cursor: pointer;
  background-image: url(''); /* Ruta de la imagen */
  background-repeat: no-repeat;
  background-position: 10px center; /* Posición de la imagen */
}
    .eliminar-btn:hover {
            background-color: #3e8e41; /* Color de hover */
        }
.evaluar-btn {
  background-color: #F7DC6F; /* Color de fondo transparente */
  color: #fff; /* Color del texto */
  border: none;
  padding: 10px 20px 7px 40px; /* Ajusta el padding izquierdo */
  font-size: 16px;
  border-radius: 25px; /* Redondear las esquinas */
  cursor: pointer;
  background-image: url(''); /* Ruta de la imagen */
  background-repeat: no-repeat;
  background-position: 10px center; /* Posición de la imagen */
}
    .evaluar-btn:hover {
            background-color: #3e8e41; /* Color de hover */
        }
    </style>
</head>
<body>
	
	<div class="hero" id="hero">
        <h2>VALORADOR DE ANTECEDENTES PROFESIONALES</h2>
		<h2></h2>
		<p style="color: #3498DB;">Software de calidad</p>
	</div>

	<nav id="menu">
		<a href="#0">VAP1.0<img src="img/0.jpg" alt=""></a>
		<a href="#1">Docentes<img src="img/1.jpg" alt=""></a>
		<a href="#2">Tribunal<img src="img/2.jpg" alt=""></a>
		<a href="#3">Evaluar<img src="img/3.jpg" alt=""></a>
		<a href="#4">Actas<img src="img/4.jpg" alt=""></a>
		<a href="#5">Protocolos<img src="img/5.jpg" alt=""></a>
        <a href="#6">Evaluados<img src="img/6.jpg" alt=""></a>
		<span class="indicador" id="indicador"></span>
	</nav>
						
	<div class="secciones">
	
		
</div>		
        <div class="seccion" id="1">
    			<div class="card" >
                    <p></p>
                    <h1 style="text-align: center;">Docentes inscriptos</h1>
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
    echo '<a href="#2" onclick="seleccionarDocente('.$row['id_docente'].', \''.$row['nombre'].'\', \''.$row['apellido'].'\')" class="btn evaluar-btn">Evaluar</a>';
} else {
    echo $row['puntaje'];
}
?>
</th>


                                    </th>
                                </tr>
                            <?php 
                                }
                                
                            ?>
                            <script>
                                function confirmarEliminacion(id) {
                                if (confirm("¿Estás seguro de que deseas eliminar este registro?")) {
                                    window.location.href = "eliminardoc.php?id=" + id;
                                return true;
                                } else {
                                return false;
                                 }
                            }
                            </script>
                        </tbody>
                        
                        </table>
                    </div>
                </div>
            </div>

			<script src="https://code.jquery.com/jquery-3.6.4.min.js" integrity="sha256-oP6HI9z1XaZNBrJURtCoUT5SUnxFr8s3BzRl+cbzUq8=" crossorigin="anonymous"></script>
            <link href="https://cdn.datatables.net/v/bs5/dt-1.13.4/datatables.min.css" rel="stylesheet"/>
            <script src="https://cdn.datatables.net/v/bs5/dt-1.13.4/datatables.min.js"></script>
            <script>
                $(document).ready(function() {
                    $('#mitabla').DataTable( {
                        language: {
                            url: 'https://cdn.datatables.net/plug-ins/1.13.1/i18n/es-ES.json'
                        },order: [[0, 'desc']]
                    } );
                } );
            </script>
		    </body>
		    </div>	
		    </div>	            			
        	</div>
    		</div>
			
            <div class="seccion" id="2">
                <div class="card">
                    <h1>Sección 2</h1>
                    <p> Formulario para CRUD de Tribunal </p>
                </div>
            </div>    
            
            <div class="seccion" id="3">
                <div class="card">
                    <h1>Sección 3</h1>
                    <p> Planilla cálculo </p>
                </div>
            </div>

            <div class="seccion" id="4">
                <div class="card">
                    <h1>Sección 4</h1>
                    <p> Formulario para CRUD Actas </p>
                </div>
            </div>

    		<div class="seccion" id="5">
	    		<div class="card">
		    		<h1>Sección 5</h1>
			    	<p> Formulario para CRUD Protocolos </p>				
			    </div>
		    </div>
	</div>	
</div>
	<script src="app.js"></script>
</body>
</html>