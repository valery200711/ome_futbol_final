<?php 
include('./conexion/auto.php'); // incluye todo el codigo de la carpeta, la cual, verifica el inicio de sesion y cierra la misma en caso de accionarse
// se rescata 2 datos mediante el metodo GET
$idEst = $_GET["est"];
$idJug = $_GET["jug"];
$consulta = "DELETE FROM estadisticas_jugadores WHERE id_estadisticas_jugadores = $idEst "; // se define la eliminacion de datos con el valor rescatado
$a = 0 ;
if($conexion -> query($consulta)) { // se verifica si la eliminacion de datos fue exitosa o hubo error y se crea el mensaje correspondiente
    $exito = ' Se ha eliminado eliminado exitosamente';
    $a = 1 ;
}else {
    $error = 'Error al eliminar la estadistica del jugador jugador';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Estadíaticas</title>
    <link rel="stylesheet" href="./stilo/style_bienvenida.css">
</head>

<body>
    <section class="main">
       <div class="log">
            <img src="./img/logo3.png" alt="Logo_Ome_Futbol">
       </div>
        <div class="art">
            <article class="contenido">
              <h2>Estadística Del Jugador Eliminada</h2>
              <?php if (isset($error) || isset($exito)) { // se verifica que se hayan creado los mensajes de error o exito
              if ($a==0) {   //segun el valor verifica si hubo error y muestra el mensaje correspondiente ?>
              <p class="error"><?php echo $error;?></p> 
              <?php }if($a==1){ //segun el valor verifica si hubo exito y muestra el mensaje correspondiente ?>
              <p class="error"><?php echo $exito;?></p> 
              <?php } }?>
            </article>
            <article class="botones">
              <a href="ome_futbol_pagina_admin.php">Inicio</a>
              <a class="admin" href="ome_futbol_estadisticas_jugador.php?id= <?php echo $idJug?>">Seguir Editando</a>
            </article>
        </div>
    </section>
</body>
</html>