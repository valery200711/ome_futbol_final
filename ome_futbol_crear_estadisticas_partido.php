<?php 
include ('./conexion/auto.php'); // incluye todo el codigo de la carpeta, la cual, verifica el inicio de sesion y cierra la misma en caso de accionarse
$a = 0 ; //se crea una variable para el manejo de mensajes de exito o error
$jug = $_GET['jug'] ; // se obtiene la id del jugador con el metodo GET para crear una consulta
$busqueda = $conexion -> query("SELECT * FROM jugadores WHERE id_jugadores = '$jug'"); // se crea una consulta del jugador obtenido
$jugador = $busqueda -> fetch_assoc() ; // se almacena toda la informacion del jugador en la variable
$id_eq = $jugador['id_equipo'] ;
if($_SERVER['REQUEST_METHOD'] == 'POST') {   // se verififca que se haya mandado informacion desde el formulario
    $idPar = $_POST['partido'] ;
    $busqueda2 = $conexion -> query("SELECT * FROM partidos WHERE id_partidos = $idPar "); // se crea una consulta para verificar si existe el partido o si el jugador es parte de alguno de los equipos
    $par = $busqueda2 -> fetch_assoc() ; // se ordena la informacion
    $local = $par['id_local'] ;
    $visitante = $par['id_visitante'] ;

    if ($jugador['id_equipo'] == $local || $jugador['id_equipo'] == $visitante ) { // se verifica que el jugador este en algun equipo del partido
        $busqueda3 = $conexion -> query("SELECT * FROM estadisticas_jugadores WHERE id_partido = $idPar AND id_jugador = $jug ") ; // se crea una consulta para verificar si ya hay estadisticas del jugador con el mismo partido
        
        if (!$busqueda3->fetch_assoc()) { // se verifica que no hayan mas registros del mismo partido para el jugador
            //se definen todos los datos a ingresar en la base de datos
            $gF = $_POST['goles'] ; 
            $fa = $_POST['faltas'] ;
            $as = $_POST['asistencias'] ;
            $am = $_POST['amarillas'] ;
            $ro = $_POST['rojas'] ;
            $consulta = "INSERT INTO estadisticas_jugadores (id_jugador , id_partido , goles , faltas ,asistencias , tarjetas_amarillas , tarjetas_rojas ) VALUES ($jug , $idPar , $gF , $fa , $as , $am , $ro) "; // se insertan los datos
            if($conexion->query($consulta)) { // se verifica que se hayan insertado los datos y define un mensaje en caso de ser exitoso o de que ocurra un error
                $exito = "estadistica creada con exito";
                $a = 1 ;
            }else {
                $error = 'Error al crear estadistica';
            }
        } else {
            $error = 'Ya existen estadisticas de este jugador para este partido';
        }        
    } else {
        $error = 'Este jugador no pertenece a ningun equipo de este partido';   
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear partidos</title>
    <link rel="stylesheet" href="./stilo/style_crear_estadisticas_partido.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Oswald:wght@200..700&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
</head>
<body>
    <form class="formulario" enctype="multipart/form-data" method="post">
     <h1>Registra Nueva estadistica para <?php echo $jugador['nombre'] ; // muestra el nombre del jugador consultado con el id rescatado del metodo GET ?></h1>
     <?php if (isset($exito) || isset($error)) { //se verifica que se haya creado el mensaje de error o exito
        if ($a==0) {  //segun el valor verifica si hubo error y muestra el mensaje correspondiente ?>
        <p class="error"><?php echo $error ;?></p> 
     <?php }?>
     <?php if ($a==1) { //segun el valor verifica si hubo exito y muestra el mensaje correspondiente ?>
        <p class="error"><?php echo $exito ;?></p> 
     <?php } }?>

      <div class="informacion">
        <label for="partido">id del partido</label>
         <select name="partido" >
            <?php 
                $consulta = $conexion -> query("SELECT * FROM partidos WHERE id_local = $id_eq  OR id_visitante = $id_eq");
                if ($consulta) {
            ?>
            <option value="" selected disabled></option>
            <?php
                while ($id_par = $consulta -> fetch_assoc()) {
            ?>
            <option value="<?php echo $id_par['id_partidos']?>"><?php echo $id_par['id_partidos']?></option>
            <?php } }else{ ?>
                <option value="" disabled selected>no hay partidos</option>
            <?php }?>
         </select>
      </div>

      <div class="informacion">
         <input type="number" placeholder="Goles" name="goles" required>
      </div>

      <div class="informacion">
         <input type="number" placeholder="Faltas" name="faltas" required>
      </div>

      <div class="informacion">
         <input type="number" placeholder="Asistencias" name="asistencias" required>
      </div>

      <div class="informacion">
         <input type="number" placeholder="Tarjetas Amarillas" name="amarillas" required>
      </div>

      <div class="informacion">
         <input type="number" placeholder="Tarjetas Rojas" name="rojas" required>
      </div>

        <input class="boton" type="submit" value="Crear"> 
        
        <div class="botones">
         <a href="ome_futbol_pagina_admin.php">Inicio</a>
         <a class="admin" href="ome_futbol_estadisticas_jugador.php?id= <?php echo $jug?>">Seguir editando</a>
        </div>
    </form>

</body>
</html>