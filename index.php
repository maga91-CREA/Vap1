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
            background-color:rgb(9, 64, 245);
            padding: 60px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);   
            width: 120%; 
        }

        .tabla {
    width: 100%;
    border-collapse: collapse;
    background-color:rgba(179, 179, 179, 0.35); /* Fondo general de la tabla */
    color:rgb(0, 0, 0); /* Texto claro */
}

.tabla th,
.tabla td {
    border: 1px solid #444; /* Borde gris oscuro */
    padding: 8px;
    text-align: center;
}

.tabla th {
    background-color:rgba(146, 238, 223, 0.64); /* Fondo del encabezado gris más claro */
    font-weight: bold;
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

		#totalPuntajeFlotante {
  position: fixed;
  top: 90px;
  right: 40px;
  background-color:rgb(19, 16, 201); /* Celeste claro */
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 5px;
  z-index: 1000;
  font-weight: bold;
  color: #000; /* Texto en negro para buena legibilidad */
  box-shadow: 0 2px 8px rgba(209, 197, 197, 0.62); /* Sombra sutil */
}

		#btnImprimir {
    position: fixed; /* Posición fija en la pantalla */
    top: 600px; /* Ajusta la distancia desde la parte superior */
    right: 40px;
    background-color:#111;
    color: white;
    border: none;
    padding: 15px;
    border-radius: 50%;
    font-size: 20px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.3);
    cursor: pointer;
    z-index: 9999;
}

#btnImprimir:hover {
  background-color: #55a049;
}

.btn-enviar-flotante {
   position: fixed; /* Posición fija en la pantalla */
    top: 140px; /* Ajusta la distancia desde la parte superior */
    right: 40px;
  z-index: 1000;
}

.btn-enviar-flotante button {
  padding: 10px 20px;
  background-color:#008f39;
  color: white;
  border: none;
  border-radius: 8px;
  font-size: 16px;
  cursor: pointer;
  box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

.btn-enviar-flotante button:hover {
  background-color:rgb(33, 90, 136);
}


	  </style>
</head>
<body>
	<!-- Contenedor de alertas -->
<div id="alerts-container" class="position-fixed top-0 end-0 p-3" style="z-index: 1080;"></div>

<!-- Bootstrap CSS y JS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Función para mostrar alertas tipo toast con Bootstrap
function showBootstrapAlert(type, message, timeout = 5000) {
  // type puede ser: 'success' | 'danger' | 'warning' | 'info'
  const container = document.getElementById('alerts-container');
  const id = 'alert-' + Date.now();

  const html = `
  <div id="${id}" class="toast align-items-center text-bg-${type} border-0 mb-2" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body">${message}</div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Cerrar"></button>
    </div>
  </div>`;

  container.insertAdjacentHTML('beforeend', html);
  const toastEl = container.querySelector('#' + id);
  const toast = new bootstrap.Toast(toastEl, { delay: timeout });
  toast.show();
}
</script>


	<nav id="menu">
		<a href="#0">VAP1.0<img src="img/0.jpg" alt=""></a>
		<a href="#1">Docentes<img src="img/1.jpg" alt=""></a>
		<a href="#2">Tribunal<img src="img/2.jpg" alt=""></a>
		<a href="#3">Evaluar<img src="img/3.jpg" alt=""></a>
		<a href="#4">Protocolos<img src="img/5.jpg" alt=""></a>
		<a href="#5"> Lista de mérito <img src="img/6e.jpg" alt="Evaluados" width="60" style="margin-left: 5px;"></a>
		<a href="#6">Actas<img src="img/4.jpg" alt=""></a>
		<span class="indicador" id="indicador"></span>
	</nav>
						
	<div class="secciones">
	
		
</div>		
            <div class="seccion" id="0">
                <h2>VALORADOR DE ANTECEDENTES PROFESIONALES</h2>
		        <h2></h2>
		        <p style="color:#113cfc;">Software de calidad</p>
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
    <div class="card shadow p-4 mb-5 rounded">
        <h1 class="mb-3">Sección 2</h1>
        <p class="lead">Formulario de Tribunal</p>
        <?php include'tribunal.php'; ?>
<br>
<br><br>

            <div class="seccion" id="3">
                <div class="card">
                    <h1>Sección 3</h1>
				<p> Planilla de cálculos </p>
				<form method="post" action="insertar_datos_planilla.php">
    <!-- Agregar estos campos ocultos al inicio del formulario -->
    <input type="hidden" id="id_docente" name="id_docente" value="">
    <input type="hidden" id="puntaje_total_hidden" name="puntaje_total" value="0">
    <input type="hidden" name="fecha" value="<?php echo date('Y-m-d'); ?>">				
					 <table class="tabla tabla1" border="1px solid black">
						<thead>
							<tr>
								<th>Cod_Item</th>
								<th>Aplica</th>
								<th>Descripción Titulo</th>
								<th>Puntos</th>
								<th>Cantidad</th>
								<th>Total_Item</th>
								<th>Total_Sección</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td height="40">1.1</td>						
								<td ><label class="switch" style="text-align: center; vertical-align: middle;">
									<input class="aplica-switch" type="checkbox"  value="1" name="aplica">
									<span class="slider"></span>
									</label>
								</td>
								<td style="text-align: center; vertical-align: middle;">
									Título de Nivel Superior de 4 (cuatro) años o mas. 
								</td>
								<td class="puntos" style="text-align: center; vertical-align: middle;">9</td>
								<td><p>Cantidad</p><input type="number" name="cantidad" min=1  class="custom-input cantidad-input"></td>
								<td class="total-item"></td>
								<td id="total-seccion" class="tabla1 total-seccion" style="text-align: bottom;" rowspan="13"></td>
							</tr>
							<tr>
								<td height="40">1.2</td>
								<td><label class="switch" style="text-align: center; vertical-align: middle;">
									<input class="aplica-switch" type="checkbox" value="1" name="aplica">
									<span class="slider"></span>
								    </label>          
								</td>
								<td style="text-align: center; vertical-align: middle;">
									Título de Nivel Superior de Bibliotecario de 3 años para la Tecnicatura Superior en bibliotecología
								</td>
								<td class="puntos" style="text-align: center; vertical-align: middle;">
									7
								</td>
								<td><p>Cantidad</p><input type="number" name="cantidad" min=1 class="custom-input cantidad-input"></td>
								<td class="total-item"></td>
								
							</tr>
							<tr>
								<td height="40">1.3</td>
								<td><label class="switch" style="text-align: center; vertical-align: middle;">
									<input class="aplica-switch" type="checkbox" value="1" name="aplica">
									<span class="slider"></span>
								    </label>          
								</td>
								<td style="text-align: center; vertical-align: middle;">
									Título de Fruticultor Enólogo de la Escuela de Enología y Frutihorticultura hasta el año 1996 para las Tecnicaturas en: Enología Frutihorticultura y en Gestón de la Producción Agropecuaria y Agroindustrial. </td>
								<td class="puntos" style="text-align: center; vertical-align: middle;">7</td>
								<td><p>Cantidad</p><input type="number" name="cantidad" min=1  class="custom-input cantidad-input"></td>
								<td class="total-item"></td>
							
								
							</tr>
							<tr>
								<td colspan="2" height="40">1.4</td>
								<td colspan="4" style="text-align: center; vertical-align: middle;">
									Título de Postgrado (reconocido por la CONEAU y relacionado con la carrera) 
								 </td>
								
								
							</tr>
							<tr>
								<td height="40">1.4.1</td>
								<td><label class="switch"style="text-align: center; vertical-align: middle;">
									<input class="aplica-switch" type="checkbox" value="1" name="aplica">
									<span class="slider"></span>
								    </label>
								</td>
								<td style="text-align: center; vertical-align: middle;">Doctorado </td>
								<td class="puntos" style="text-align: center; vertical-align: middle;">4</td>
								<td><p>Cantidad</p><input type="number" name="cantidad" min=1  class="custom-input cantidad-input"></td>
								<td class="total-item"></td>
								
							
							</tr>
							<tr>
								<td height="40">1.4.2</td>
								<td><label class="switch"style="text-align: center; vertical-align: middle;">
									<input class="aplica-switch" type="checkbox" value="1" name="aplica">
									<span class="slider"></span>
									</label>         
								</td>
								<td style="text-align: center; vertical-align: middle;">Maestría</td>
								<td class="puntos" style="text-align: center; vertical-align: middle;">3</td>
								<td><p>Cantidad</p><input type="number" name="cantidad" min=1  class="custom-input cantidad-input"></td>
								<td class="total-item"></td>
								
								
							</tr>
							<tr>
								<td height="40">1.4.3</td>
								<td><label class="switch"style="text-align: center; vertical-align: middle;">
									<input class="aplica-switch" type="checkbox" value="1" name="aplica">
									<span class="slider"></span>
								    </label>         
								</td>
								<td style="text-align: center; vertical-align: middle;">Especialización</td>
								<td class="puntos" style="text-align: center; vertical-align: middle;">1.5</td>
								<td><p>Cantidad</p><input type="number" name="cantidad"  min=1 class="custom-input cantidad-input"></td>
								<td class="total-item"></td>
							
								
							</tr>
							<tr>
								<td height="40">1.4.4</td>
								<td><label class="switch"style="text-align: center; vertical-align: middle;">
									<input class="aplica-switch" type="checkbox" value="1" name="aplica">
									<span class="slider"></span>
								  </label>         
								</td>
								<td style="text-align: center; vertical-align: middle;">Diplomatura (sólo se aceptará uno por año, con presentación de Certificado Analítico y Especificación de la fecha en la que se cursó)</td>
								<td class="puntos" style="text-align: center; vertical-align: middle;">1</td>
								<td><p>Cantidad</p><input type="number" name="cantidad" min=1  class="custom-input cantidad-input"></td>
								<td class="total-item"></td>
								
								
							</tr>
							<tr>
								<td colspan="2" height="40">1.5</td>
								<td colspan="4" style="text-align: center; vertical-align: middle;">
									Otros Títulos 
								 </td>
								
								
							</tr>
							<tr>
								<td height="40">1.5.1</td>
								<td><label class="switch"style="text-align: center; vertical-align: middle;">
									<input class="aplica-switch" type="checkbox" value="1"  name="aplica">
									<span class="slider"></span>
								    </label>         
								</td>
								<td style="text-align: center; vertical-align: middle;">Título de Grado universitario relacionado con la Educación </td>
								<td class="puntos" style="text-align: center; vertical-align: middle;">2</td>
								<td><p>Cantidad</p><input type="number" name="cantidad" min=1 class="custom-input cantidad-input"></td>
								<td class="total-item"></td>
								
								
							</tr>
							<tr>
								<td height="40">1.5.2</td>
								<td><label class="switch"style="text-align: center; vertical-align: middle;">
									<input class="aplica-switch" type="checkbox" value="1" name="aplica">
									<span class="slider"></span>
								    </label>         
								</td>
								<td style="text-align: center; vertical-align: middle;">Título de Grado universitario relacionado con la Educación</td>
								<td class="puntos" style="text-align: center; vertical-align: middle;">2</td>
								<td><p>Cantidad</p><input type="number" name="cantidad" min=1 class="custom-input cantidad-input"></td>
								<td class="total-item"></td>
							
							
							</tr>
							<tr>
								<td height="40">1.5.3</td>
								<td><label class="switch"style="text-align: center; vertical-align: middle;">
									<input class="aplica-switch" type="checkbox" value="1" name="aplica">
									<span class="slider"></span>
								    </label>         
								</td>
								<td style="text-align: center; vertical-align: middle;">Título de Técnico superior relacionado a la carrera y al espacio curricular. </td>
								<td class="puntos" style="text-align: center; vertical-align: middle;">1.5</td>
								<td><p>Cantidad</p><input type="number" name="cantidad" min=1  class="custom-input cantidad-input"></td>
								<td class="total-item"></td>
							
							
							</tr>
							<tr>
								<td height="40">1.5.4</td>
								<td><label class="switch"style="text-align: center; vertical-align: middle;">
									<input class="aplica-switch" type="checkbox" value="1" name="aplica">
									<span class="slider"></span>
								    </label>         
								</td>
								<td style="text-align: center; vertical-align: middle;">Título de Técnico superior relacionado a la carrera y al espacio curricular.</td>
								<td class="puntos" style="text-align: center; vertical-align: middle;">0.5</td>
								<td><p>Cantidad</p><input type="number" name="cantidad" min=1 class="custom-input cantidad-input"></td>
								<td class="total-item"></td>
						
								
							</tr>
						</tbody>
				</table>
				<br><br>
				<table class="tabla tabla2" border="1px solid black">
					<thead>
						<tr>
							<th>Cod_Item</th>
							<th>Aplica</th>
							<th>Descripción Antecedentes</th>
							<th colspan="3">Puntos</th>
							<th colspan="3">Cantidad</th>
							<th>Total_Item</th>
							<th>Total_Sección</th>						
						</tr>
					</thead>
					<tbody>
						<tr>
							<td colspan="2" height="40">2.1</td>						
							
							<td colspan="9" style="text-align: center; vertical-align: middle;">
								Antecedentes Docentes
							</td>
						</tr>
						<tr>
							<td height="40">2.1.1</td>
							<td><label class="switch" style="text-align: center; vertical-align: middle;">
								<input class="aplica-switch" type="checkbox" value="1" name="aplica">
								<span class="slider"></span>
								</label>          
							</td>
							<td style="text-align: center; vertical-align: middle;">
								Antigüedad en el espacio curricular o equivalente en el Nivel Superior Técnico
							</td>
							<td colspan="3" class="puntos1" data-puntos="0.25" style="text-align: center; vertical-align: middle;">
								0.25 por año
							</td>
							<td colspan="3"><p>Cantidad</p><input type="number" min=1 name="cantidad1" value="" class="custom-input cantidad1-input large_input"></td>
							<td class="total-item"></td>
							<td rowspan="22" id="total-seccion" class="tabla2 total-seccion"></td>
						</tr>
						<tr>
							<td height="40">2.1.2 </td>
							<td><label class="switch" style="text-align: center; vertical-align: middle;">
								<input class="aplica-switch" type="checkbox" value="1" name="aplica">
								<span class="slider"></span>
								</label>          
							</td>
							<td style="text-align: center; vertical-align: middle;">
								Antigüedad en otros espacios curriculares del Nivel Superior Técnico
							</td>
							<td colspan="3" class="puntos1" data-puntos="0.10" style="text-align: center; vertical-align: middle;"> 0.10 por año</td>
							<td colspan="3"><p>Cantidad</p><input type="number"min=1   name="cantidad1" value="" class="custom-input cantidad1-input large_input"></td>
							<td class="total-item"></td>
						</tr>
						<tr>
							<td height="40">2.1.3 </td>
							<td><label class="switch"style="text-align: center; vertical-align: middle;">
								<input class="aplica-switch" type="checkbox" value="1" name="aplica">
								<span class="slider"></span>
								</label>
							</td>
							<td style="text-align: center; vertical-align: middle;">Antigüedad en otros espacios curriculares del Nivel Superior </td>
							<td colspan="3" class="puntos1" data-puntos="0.05" style="text-align: center; vertical-align: middle;">0.05 por año </td>
							<td colspan="3"><p>Cantidad</p><input type="number" min=1  name="cantidad1" value="" class="custom-input cantidad1-input large_input"></td>
							<td class="total-item"></td>
					
						</tr>
						<tr>
							<td height="40">2.1.4 </td>
							<td><label class="switch"style="text-align: center; vertical-align: middle;">
								<input class="aplica-switch" type="checkbox" value="1" name="aplica">
								<span class="slider"></span>
								</label>
							</td>
							<td style="text-align: center; vertical-align: middle;">Antigüedad como Profesor titular en cátedras universitarias afines al espacio curricular. </td>
							<td colspan="3" class="puntos1" data-puntos="0.10" style="text-align: center; vertical-align: middle;"> 0.10 por año</td>
							<td colspan="3"><p>Cantidad</p><input type="number" min=1  name="cantidad1" value="" class="custom-input cantidad1-input large_input"></td>
							<td class="total-item"></td>
						
						</tr>
						<tr>
							<td height="40">2.1.5 </td>
							<td><label class="switch"style="text-align: center; vertical-align: middle;">
								<input class="aplica-switch" type="checkbox" value="1" name="aplica">
								<span class="slider"></span>
								</label>         
							</td>
							<td style="text-align: center; vertical-align: middle;">Antigüedad como profesor adjunto, asociado y/o JTP en cátedras universitarias afines al espacio curricular. </td>
							<td colspan="3" class="puntos1" data-puntos="0.05" style="text-align: center; vertical-align: middle;">0.05 por año </td>
							<td colspan="3"><p>Cantidad</p><input type="number" min=1  name="cantidad1" value="" class="custom-input cantidad1-input large_input"></td>
							
							<td class="total-item"></td>
							
						</tr>
						<tr>
							<td colspan="2" height="40">2.1.6 </td>
							
							<td  colspan="8" style="text-align: center; vertical-align: middle;">
								Capacitación recibida: Cursos, seminarios, jornadas, etc. Que estén directamente vinculados al espacio curricular y a la carrera, realizada en los últimos 5 años.
							 </td>
						</tr>
						<tr>
							<td height="40">2.1.6.1</td>
							<td><label class="switch"style="text-align: center; vertical-align: middle;">
								<input class="aplica-switch" type="checkbox" value="1" name="aplica">
								<span class="slider"></span>
								</label>         
							</td>
							<td style="text-align: center; vertical-align: middle;">Cursos del Programa ENFOCO: </td>
							<td colspan="3" class="puntos1" data-puntos="0.35" style="text-align: center; vertical-align: middle;">: 0.35 por curso, etc. </td>
							<td colspan="3"><p>Cantidad</p><input type="number" min=1  name="cantidad1" value="" class="custom-input cantidad1-input large_input"></td>
							
							<td class="total-item"></td>
						
						</tr>
						<tr>
							<td height="40">2.1.6.2 </td>
							<td><label class="switch"style="text-align: center; vertical-align: middle;">
								<input class="aplica-switch" type="checkbox" value="1" name="aplica">
								<span class="slider"></span>
								</label>         
							</td>
							<td style="text-align: center; vertical-align: middle;"> Con evaluación, con un mínimo de 30 hs: </td>
							<td colspan="3" class="puntos1" data-puntos="0.25" style="text-align: center; vertical-align: middle;"> 0.25 por curso, etc.</td>
							<td colspan="3"><p>Cantidad</p><input type="number" min=1  name="cantidad1" value="" class="custom-input cantidad1-input large_input"></td>
							<td class="total-item"></td>
							
						</tr>
						<tr>
							<td height="40">2.1.6.3</td>
							<td><label class="switch"style="text-align: center; vertical-align: middle;">
								<input class="aplica-switch" type="checkbox" value="1" name="aplica">
								<span class="slider"></span>
								</label>         
							</td>
							<td style="text-align: center; vertical-align: middle;">Con evaluación, con menos de 30 hs: </td>
							<td colspan="3" class="puntos1" data-puntos="0.15" style="text-align: center; vertical-align: middle;">0.15 por curso, etc.</td>
							<td colspan="3"><p>Cantidad</p><input type="number" min=1  name="cantidad1" value="" class="custom-input cantidad1-input large_input"></td>
							
							<td class="total-item"></td>
							
						</tr>
						<tr>
							<td height="40">2.1.6.4</td>
							<td><label class="switch"style="text-align: center; vertical-align: middle;">
								<input class="aplica-switch" type="checkbox" value="1" name="aplica">
								<span class="slider"></span>
								</label>         
							</td>
							<td style="text-align: center; vertical-align: middle;">Con evaluación, donde se detallan días y no horas:</td>
							<td colspan="3" class="puntos1" data-puntos="0.15" style="text-align: center; vertical-align: middle;">0.15 por curso, etc. </td>
							<td colspan="3"><p>Cantidad</p><input type="number" min=1  name="cantidad1" value="" class="custom-input cantidad1-input large_input"></td>
							
							<td class="total-item"></td>
							
						</tr>
						<tr>
							<td height="40">2.1.6.5</td>
							<td><label class="switch"style="text-align: center; vertical-align: middle;">
								<input class="aplica-switch" type="checkbox" value="1" name="aplica">
								<span class="slider"></span>
								</label>         
							</td>
							<td style="text-align: center; vertical-align: middle;">Sin evaluación, con un mínimo de 30 hs:</td>
							<td colspan="3" class="puntos1" data-puntos="0.15" style="text-align: center; vertical-align: middle;">0.15 por curso, etc.</td>
							<td colspan="3"><p>Cantidad</p><input type="number" min=1 name="cantidad1" value="" class="custom-input cantidad1-input large_input"></td>
			
							<td class="total-item"></td>
							
						</tr>
						<tr>
							<td height="40">2.1.6.6</td>
							<td><label class="switch"style="text-align: center; vertical-align: middle;">
								<input class="aplica-switch" type="checkbox" value="1" name="aplica">
								<span class="slider"></span>
								</label>         
							</td>
							<td style="text-align: center; vertical-align: middle;">Sin evaluación con menos de 30 hs o sin especificar las horas:</td>
							<td colspan="3"  class="puntos1" data-puntos="0.05" style="text-align: center; vertical-align: middle;">0.05 por curso, etc.</td>
							<td colspan="3"><p>Cantidad</p><input type="number" min=1  name="cantidad1" value="" class="custom-input cantidad1-input large_input"></td>
							
							<td class="total-item"></td>
							
						</tr>
						<tr>
							<td height="40">2.1.6.7</td>
							<td><label class="switch"style="text-align: center; vertical-align: middle;">
								<input class="aplica-switch" type="checkbox" value="1" name="aplica">
								<span class="slider"></span>
								</label>         
							</td>
							<td style="text-align: center; vertical-align: middle;">Sin evaluación, donde se detallan día y no horas:</td>
							<td colspan="3" class="puntos1" data-puntos="0.10" style="text-align: center; vertical-align: middle;">0.10 por curso, etc.</td>
							<td colspan="3"><p>Cantidad</p><input type="number" min=1  name="cantidad1" value="" class="custom-input cantidad1-input large_input"></td>
							
							<td class="total-item"></td>
							
						</tr>
						<tr>
							<td height="40">2.1.7</td>
							<td><label class="switch"style="text-align: center; vertical-align: middle;">
								<input class="aplica-switch" type="checkbox" value="1" name="aplica">
								<span class="slider"></span>
								</label>         
							</td>
							<td style="text-align: center; vertical-align: middle;">Expositor y/o autor de trabajos presentados en congresos, simposios, etc, directamente vinculados al espacio curricular y a la carrera, en los últimos 5 años.</td>
							<td colspan="3" class="puntos1" data-puntos="0.70" style="text-align: center; vertical-align: middle;">0.70 por cada uno</td>
							<td colspan="3"><p>Cantidad</p><input type="number" min=1  name="cantidad1" value="" class="custom-input cantidad1-input large_input"></td>
							
							<td class="total-item"></td>
							
						</tr>
						<tr>
							<td height="40">2.1.8</td>
							<td><label class="switch"style="text-align: center; vertical-align: middle;">
								<input class="aplica-switch" type="checkbox" value="1" name="aplica">
								<span class="slider"></span>
								</label>         
							</td>
							<td style="text-align: center; vertical-align: middle;">Publicaciones relacionadas al espacio curricular y a la carrera, de los últimos 5 años.</td>
							<td colspan="2" class="puntos1" data-puntos="1" style="text-align: center; vertical-align: middle;">Con referato: 1 por cada una.</td>
							<td class="puntos2" data-puntos="0.25" style="text-align: center; vertical-align: middle;">Sin referato: 0.25 por cada una.</td>
							<td colspan="2"><p>Cantidad</p><input type="number" min=1  name="cantidad1" value="" class="custom-input cantidad1-input"></td>
							<td><p>Cantidad</p><input type="number" min=1  name="cantidad2" value="" class="custom-input cantidad2-input"></td>
							<td class="total-item"></td>
							
						</tr>
						<tr>
							<td height="40">2.1.9</td>
							<td><label class="switch"style="text-align: center; vertical-align: middle;">
								<input class="aplica-switch" type="checkbox" value="1" name="aplica">
								<span class="slider"></span>
								</label>         
							</td>
							<td style="text-align: center; vertical-align: middle;">Participación en la elaboración de diseños curriculares de carreras de Nivel Superior Técnico en los últimos 5 años</td>
							<td colspan="3" class="puntos1" data-puntos="1" style="text-align: center; vertical-align: middle;">1 por participación</td>
							<td colspan="3"><p>Cantidad</p><input type="number" min=1  name="cantidad1" value="" class="custom-input cantidad1-input large_input"></td>
					
							<td class="total-item"></td>
							
						</tr>
						<tr>
							<td height="40">2.1.10</td>
							<td><label class="switch"style="text-align: center; vertical-align: middle;">
								<input class="aplica-switch" type="checkbox" value="1" name="aplica">
								<span class="slider"></span>
								</label>         
							</td>
							<td style="text-align: center; vertical-align: middle;">Investigación aplicada , relacionada con el espacio curricular y la carrera, realizada en los últimos 5 años.</td>
							<td colspan="3" class="puntos1" data-puntos="2" style="text-align: center; vertical-align: middle;">2 por investigación</td>
							<td colspan="3"><p>Cantidad</p><input type="number" min=1  name="cantidad1" value="" class="custom-input cantidad1-input large_input"></td>
							
							<td class="total-item"></td>
							
						</tr>
						<tr>
							<td height="40">2.1.11</td>
							<td><label class="switch"style="text-align: center; vertical-align: middle;">
								<input class="aplica-switch" type="checkbox" value="1" name="aplica">
								<span class="slider"></span>
								</label>         
							</td>
							<td style="text-align: center; vertical-align: middle;">Jurado y/o ceedor de Concursos en I.S.F.T a partir del 2016</td>
							<td colspan="3" class="puntos1" data-puntos="0.05" style="text-align: center; vertical-align: middle;">0.05 por Actuación</td>
							<td colspan="3"><p>Cantidad</p><input type="number" min=1  name="cantidad1" value="" class="custom-input cantidad1-input large_input"></td>
					
							<td class="total-item"></td>
							
						</tr>
						<tr>
							<td height="40">2.1.12</td>
							<td><label class="switch"style="text-align: center; vertical-align: middle;">
								<input class="aplica-switch" type="checkbox" value="1" name="aplica">
								<span class="slider"></span>
								</label>         
							</td>
							<td style="text-align: center; vertical-align: middle;">Becas, Premios relacionados con el espacio curricular y con la carrera, realizados en los últimos 5 años.</td>
							<td class="puntos1" data-puntos="0.20" style="text-align: center; vertical-align: middle;">Internacionales: 0.20</td>
							<td class="puntos2" data-puntos="0.10" style="text-align: center; vertical-align: middle;">Nacionales: 0.10</td>
							<td class="puntos3" data-puntos="0.05" style="text-align: center; vertical-align: middle;">Provinciales y/o municipales: 0.05</td>
							<td><p>Cantidad</p><input type="number" min=1  name="cantidad1" value="" class="custom-input cantidad1-input"></td>
							<td><p>Cantidad</p><input type="number" min=1  name="cantidad2" value="" class="custom-input cantidad2-input"></td>
							<td><p>Cantidad</p><input type="number"min=1  name="cantidad3" value="" class="custom-input cantidad3-input"></td>
							<td class="total-item"></td>
							
						</tr>
						<tr>
							<td colspan="2" height="40">2.2</td>
							
							<td colspan="8" style="text-align: center; vertical-align: middle;">
								Antecedentes laborales relacionados con el espacio curricular y la carrera (Será obligatorio presentar certificaciones que acrediten fehacientemente estos antecedentes, con aclaración de las funciones cumplidas)
							</td>
							
						</tr>
						<tr>
							<td height="40">2.2.1</td>
							<td><label class="switch"style="text-align: center; vertical-align: middle;">
								<input class="aplica-switch" type="checkbox" value="1" name="aplica">
								<span class="slider"></span>
								</label>         
							</td>
							<td style="text-align: center; vertical-align: middle;">Antecedentes en empresas PyMEs, organismos del Estado no mayor a 15 años a la fecha de postiulación.</td>
							<td colspan="3" class="puntos1" data-puntos="0.5" style="text-align: center; vertical-align: middle;">0.5 por año de actividad</td>
							<td colspan="3"><p>Cantidad</p><input type="number" min=1  name="cantidad1" value="" class="custom-input cantidad1-input large_input"></td>
						
							<td class="total-item"></td>
						
						</tr>
						<tr>
							<td height="40">2.2.2</td>
							<td><label class="switch"style="text-align: center; vertical-align: middle;">
								<input class="aplica-switch" type="checkbox" value="1" name="aplica">
								<span class="slider"></span>
								</label>         
							</td>
							<td style="text-align: center; vertical-align: middle;">
							    Antecedentes en empresass PyMEs, y/o emprendimientos propios no mayor a 15 años a la fecha de postulación (deberá presentar constancia de inscripción en AFIP y DGR, de fecha actualizada al momento del concurso).
							</td>
							<td colspan="3" class="puntos1" data-puntos="1" style="text-align: center; vertical-align: middle;">1 por año de actividad.</td>
							<td colspan="3"><p>Cantidad</p><input type="number" min=1  name="cantidad1" value="" class="custom-input cantidad1-input large_input"></td>
							<td class="total-item"></td>
							
						</tr>
					</tbody>
				</table>
				
				<br><br>
				<script src="calculo.js"></script>
				<script src="calculo2.js"></script>		
				<script src="actualizarPuntajeTotal.js"></script>	
			   <div class="btn-enviar-flotante">
    <button type="submit" onclick="return validarFormulario()">Enviar</button>
</div>
<!-- Botón flotante para imprimir/guardar como PDF -->
 <button onclick="return imprimirPaginaSeguro()" 
        id="btnImprimir" 
        type="button"
        title="Imprimir o guardar PDF">🖨️</button>
		
	
	
				<div id="totalPuntajeFlotante" style="
				position: fixed;
				top: 90px;
				right: 40px;
				background-color: rgba(247, 242, 242, 0.9);
				padding: 10px 15px;
				border: 1px solid #ccc;
				border-radius: 5px;
				font-weight: bold;
				z-index: 1000;
				">
			
				Puntaje Total: <span id="puntajeTotal">0.00</span>
				</div>
			</form>
			
				
			</div>
				
	    		</div>
		    </div>


    		<div class="seccion" id="4">
	    		<div class="card">

			    	<p> Formulario para CRUD Protocolos </p>	
					<?php
					include 'protocolo.php';
					?>			
			    </div>
		    </div>
			</div>

		
				<div class="seccion" id="5">
		    		<div class="card">
			    		<?php
						include 'lista_merito.php';
						?>
		    		</div>
				</div>
			</div>

	    		<div class="seccion" id="6">
                <div class="card">
					<?php
					include 'acta.php';
					?>
                </div>
            </div>
	</div>	

</div>
	<script src="app.js"></script>

	<script>
		function imprimirPaginaSeguro() {
    try {
        // Prevenir comportamiento por defecto
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }
        
        // Imprimir con un pequeño retraso para estabilidad
        setTimeout(() => {
            window.print();
        }, 100);
        
    } catch (error) {
        console.error('Error al imprimir:', error);
        alert('Error al intentar imprimir la página');
    }
    
    return false; // Prevenir cualquier navegación
}
document.addEventListener('DOMContentLoaded', function () {
    const cantidadInputs = document.querySelectorAll('input[type="number"]');
    const aplicaCheckboxes = document.querySelectorAll('input[type="checkbox"]');
    const puntajeTotalElement = document.querySelector('#puntajeTotal');

    function calcularTotal() {
        let total = 0;
        const filas = document.querySelectorAll('table tr');

        filas.forEach((fila) => {
            const aplica = fila.querySelector('input[type="checkbox"]');
            
            if (aplica && aplica.checked) {
                // Para tabla1 (estructura simple: un punto, una cantidad)
                const cantidadInput = fila.querySelector('input[name="cantidad"]');
                const puntosCell = fila.querySelector('.puntos');
                
                if (cantidadInput && puntosCell) {
                    const puntos = parseFloat(puntosCell.textContent) || 0;
                    const cantidad = parseFloat(cantidadInput.value) || 0;
                    total += puntos * cantidad;
                }

                // Para tabla2 (estructura compleja: múltiples puntos y cantidades)
                const cantidad1Input = fila.querySelector('input[name="cantidad1"]');
                const cantidad2Input = fila.querySelector('input[name="cantidad2"]');
                const cantidad3Input = fila.querySelector('input[name="cantidad3"]');
                
                const puntos1Cell = fila.querySelector('.puntos1');
                const puntos2Cell = fila.querySelector('.puntos2');
                const puntos3Cell = fila.querySelector('.puntos3');

                // Calcular primera cantidad
                if (cantidad1Input && puntos1Cell) {
                    const puntos1 = parseFloat(puntos1Cell.getAttribute('data-puntos')) || 0;
                    const cantidad1 = parseFloat(cantidad1Input.value) || 0;
                    total += puntos1 * cantidad1;
                }

                // Calcular segunda cantidad
                if (cantidad2Input && puntos2Cell) {
                    const puntos2 = parseFloat(puntos2Cell.getAttribute('data-puntos')) || 0;
                    const cantidad2 = parseFloat(cantidad2Input.value) || 0;
                    total += puntos2 * cantidad2;
                }

                // Calcular tercera cantidad
                if (cantidad3Input && puntos3Cell) {
                    const puntos3 = parseFloat(puntos3Cell.getAttribute('data-puntos')) || 0;
                    const cantidad3 = parseFloat(cantidad3Input.value) || 0;
                    total += puntos3 * cantidad3;
                }
            }
        });

        // Actualizar el puntaje total
        if (puntajeTotalElement) {
            puntajeTotalElement.textContent = total.toFixed(2);
            // Actualizar también el campo oculto
            const hiddenInput = document.getElementById('puntaje_total_hidden');
            if (hiddenInput) {
                hiddenInput.value = total.toFixed(2);
            }
        }

        // Actualizar totales por sección
        actualizarTotalesSecciones();
    }

    function actualizarTotalesSecciones() {
        // Calcular total sección 1 (tabla1)
        let totalSeccion1 = 0;
        const filasTabla1 = document.querySelectorAll('.tabla1 tr');
        
        filasTabla1.forEach((fila) => {
            const aplica = fila.querySelector('input[type="checkbox"]');
            const cantidadInput = fila.querySelector('input[name="cantidad"]');
            const puntosCell = fila.querySelector('.puntos');
            
            if (aplica && aplica.checked && cantidadInput && puntosCell) {
                const puntos = parseFloat(puntosCell.textContent) || 0;
                const cantidad = parseFloat(cantidadInput.value) || 0;
                totalSeccion1 += puntos * cantidad;
            }
        });

        // Calcular total sección 2 (tabla2)
        let totalSeccion2 = 0;
        const filasTabla2 = document.querySelectorAll('.tabla2 tr');
        
        filasTabla2.forEach((fila) => {
            const aplica = fila.querySelector('input[type="checkbox"]');
            
            if (aplica && aplica.checked) {
                const cantidad1Input = fila.querySelector('input[name="cantidad1"]');
                const cantidad2Input = fila.querySelector('input[name="cantidad2"]');
                const cantidad3Input = fila.querySelector('input[name="cantidad3"]');
                
                const puntos1Cell = fila.querySelector('.puntos1');
                const puntos2Cell = fila.querySelector('.puntos2');
                const puntos3Cell = fila.querySelector('.puntos3');

                if (cantidad1Input && puntos1Cell) {
                    const puntos1 = parseFloat(puntos1Cell.getAttribute('data-puntos')) || 0;
                    const cantidad1 = parseFloat(cantidad1Input.value) || 0;
                    totalSeccion2 += puntos1 * cantidad1;
                }

                if (cantidad2Input && puntos2Cell) {
                    const puntos2 = parseFloat(puntos2Cell.getAttribute('data-puntos')) || 0;
                    const cantidad2 = parseFloat(cantidad2Input.value) || 0;
                    totalSeccion2 += puntos2 * cantidad2;
                }

                if (cantidad3Input && puntos3Cell) {
                    const puntos3 = parseFloat(puntos3Cell.getAttribute('data-puntos')) || 0;
                    const cantidad3 = parseFloat(cantidad3Input.value) || 0;
                    totalSeccion2 += puntos3 * cantidad3;
                }
            }
        });

        // Actualizar los totales de sección en la interfaz
        const totalSeccion1Element = document.querySelector('.tabla1 .total-seccion');
        const totalSeccion2Element = document.querySelector('.tabla2 .total-seccion');
        
        if (totalSeccion1Element) {
            totalSeccion1Element.textContent = totalSeccion1.toFixed(2);
        }
        
        if (totalSeccion2Element) {
            totalSeccion2Element.textContent = totalSeccion2.toFixed(2);
        }
    }

    // Escuchar eventos en todos los inputs
    cantidadInputs.forEach(input => {
        input.addEventListener('input', calcularTotal);
    });

    aplicaCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', calcularTotal);
    });

    // Calcular al cargar la página
    calcularTotal();
});

// Función para seleccionar un docente desde la tabla
function seleccionarDocente(id, nombre, apellido) {
    document.getElementById('id_docente').value = id;
    
    // Mostrar qué docente está seleccionado
    let mensaje = document.getElementById('docente-seleccionado');
    if (!mensaje) {
        mensaje = document.createElement('div');
        mensaje.id = 'docente-seleccionado';
        mensaje.style.cssText = `
            position: fixed;
            top: 190px;
            right: 40px;
            background-color:#113cfc;
            color: white;
            padding: 10px;
            border-radius: 5px;
            z-index: 1000;
        `;
        document.body.appendChild(mensaje);
    }
    mensaje.innerHTML = `${apellido}, ${nombre}`;
}

// Validar antes de enviar
function validarFormulario() {
    const idDocente = document.getElementById('id_docente').value;
    if (!idDocente) {
        alert('Debe seleccionar un docente antes de enviar la evaluación');
        return false;
    }
    return true;
}
</script>

</body>
</html>