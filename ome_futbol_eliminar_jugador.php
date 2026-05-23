<?php 
include('./conexion/auto.php'); // incluye todo el codigo de la carpeta, la cual, verifica el inicio de sesion y cierra la misma en caso de accionarse
$id_J = $_GET["id"]; // se rescata el id mediante el metodo GET
$resultado = $conexion -> query("SELECT * FROM jugadores WHERE id_jugadores = '$id_J'"); // se crea una consulta del jugador
$jugadores = $resultado -> fetch_assoc(); // se organizan los datos de la consulta
$id_eq = $jugadores['id_equipo'] ;
$consulta = "DELETE FROM jugadores WHERE id_jugadores = '$id_J'"; // se define la eliminacion de datos con el valor rescatado
$a = 0 ;
if($conexion -> query($consulta)) { // se verifica si la eliminacion de datos fue exitosa o hubo error y se crea el mensaje correspondiente
  $exito = 'Se ha eliminado exitosamente';
  $a = 1 ;
}else {
  $error = 'Error al eliminar al jugador';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Jugador</title>
    <link rel="stylesheet" href="./stilo/style_bienvenida.css">
</head>
<body>
    <section class="main">
       <div class="log">
          <img src="./img/logo3.png" alt="Logo_Ome_Futbol">
       </div>
       <div class="art">
        <article class="contenido">
          <h2>Jugador Eliminado</h2>
          <?php if (isset($error) || isset($exito)) { // se verifica que se hayan creado los mensajes de error o exito
          if ($a==0) { //segun el valor verifica si hubo error y muestra el mensaje correspondiente ?>
          <p class="error"><?php echo $error;?></p> 
          <?php }if($a==1){ //segun el valor verifica si hubo exito y muestra el mensaje correspondiente ?>
          <p class="error"><?php echo $exito;?></p> 
          <?php } }?>
        </article>
        <article class="botones">
          <a href="ome_futbol_pagina_admin.php">Inicio</a>
          <a class="admin" href="ome_futbol_gestion_jugadores.php?id= <?php echo $id_eq ;?>">Seguir editando</a>
        </article>
       </div>
    </section>

</body>
</html>