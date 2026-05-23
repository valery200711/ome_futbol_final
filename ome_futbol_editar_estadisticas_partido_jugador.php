<?php
include ('./conexion/auto.php'); // incluye todo el codigo de la carpeta, la cual, verifica el inicio de sesion y cierra la misma en caso de accionarse
// se rescatan 2 datos mediante el metodo GET
$jug = $_GET['jug'];
$part = $_GET['part'] ;
$resultado = $conexion -> query("SELECT nombre , id_partido as partido , goles , faltas , asistencias , tarjetas_amarillas , tarjetas_rojas FROM estadisticas_jugadores as ej join jugadores as j  on j.id_jugadores = ej.id_jugador WHERE ej.id_jugador='$jug' AND id_partido = '$part' ") ; // se consulta los datos a actualizar
$jugadores = $resultado -> fetch_assoc(); // se ordenan los datos
$a = 0 ;
if($_SERVER['REQUEST_METHOD'] == 'POST') {    // se verifica si se mando informacion mediante el formulario 
    //se definen los valores a insertar
    $gF = $_POST['goles'] ;
    $fa = $_POST['faltas'] ;
    $as = $_POST['asistencias'] ;
    $am = $_POST['amarillas'] ;
    $ro = $_POST['rojas'] ;
    $consulta = "UPDATE estadisticas_jugadores SET goles = '$gF' , faltas = '$fa' , asistencias = '$as' , tarjetas_amarillas = '$am' , tarjetas_rojas = '$ro' WHERE id_jugador='$jug' AND id_partido = '$part'"; // se define la actualizacion de datos
    if($conexion->query($consulta)) { // se verifica si la actualizacion fue exitosa o si ocurrio un error y define un mensaje correspondiente
        $exito = "Registro modificado correctamente";
        $a = 1 ;
    }else {
        $error = 'Error al actualizar el equipo';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./stilo/style_editar_estadisticas_parjug.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Oswald:wght@200..700&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
    
</head>
<body>
    <form  class="formulario" method="post">
       <h1>Actualizar Datos</h1>
        <input type="hidden" name="id_J" value="<?php echo $jug ; // se manda el valor rescatado ?>" required>
        <?php if (isset($exito) || isset($error)) { // se verifica que se hayan creado los mensajes de error o exito
        if ($a==0) { //segun el valor verifica si hubo error y muestra el mensaje correspondiente ?>
        <p class="error"><?php echo $error ;?></p> 
        <?php } if ($a==1) { //segun el valor verifica si hubo exito y muestra el mensaje correspondiente  ?>
        <p class="error"><?php echo $exito ;?></p> 
        <?php } }?>

        <label class="nombre" for="nombre"><?php echo $jugadores['nombre'] ; // '*' = mediante la consulta se muestran los datos a actualizar?></label>

        <div class="informacion">
         <label for="goles">Goles</label>
         <input type="number" name="goles" value="<?php echo $jugadores['goles'] ; // '*' ->?>" required>
        </div>
        <div class="informacion">
         <label for="faltas">Faltas</label>
         <input type="number" name="faltas" value="<?php echo $jugadores['faltas'] ; // '*' ->?>" required>
        </div>
        <div class="informacion">
         <label for="asistencias">Asistencias</label>
         <input type="number" name="asistencias" value="<?php echo $jugadores['asistencias'] ; // '*' ->?>" required>
        </div>
        <div class="informacion">
         <label for="amarillas">Tarjetas Amarillas</label>
         <input type="number" name="amarillas" value="<?php echo $jugadores['tarjetas_amarillas'] ; // '*' ->?>" required>
        </div>
        <div class="informacion">
         <label for="rojas">Tarjetas Rojas</label>
         <input type="number" name="rojas" value="<?php echo $jugadores['tarjetas_rojas'] ; // '*' ->?>" required>
        </div>

        <input class="boton" type="submit" value="Actualizar"> 
        
        <div class="botones">
         <a href="ome_futbol_pagina_admin.php">Inicio</a>
         <a class="admin" href="ome_futbol_estadisticas_jugador.php?id= <?php echo $jug ; // se manda mediante el metodo GET el id del jugador para mostrar la informacion de las estadisticas nuevamente?>">Seguir Editando</a>
        </div>
    </form>
</body>
</html>