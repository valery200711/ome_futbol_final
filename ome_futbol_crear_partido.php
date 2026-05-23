<?php
include ('./conexion/auto.php'); // incluye todo el codigo de la carpeta, la cual, verifica el inicio de sesion y cierra la misma en caso de accionarse
$a = 0 ;
if ($_SERVER['REQUEST_METHOD'] === 'POST') { // se verifica si se mando informacion mediante el formulario
    //se define toda la informacion a insertar
    $local = $_POST['local'] ;
    $visitante = $_POST['visitante'] ;
    $fecha = $_POST['fecha'] ;
    $accion = "INSERT INTO partidos(id_local,id_visitante,fecha) VALUES ($local,$visitante,'$fecha')"; // se insertan la informacion a la base de datos
    //se definen los mensajes de error y exito
    $error = 'Error al agregar el partido';
    $exito = 'Se ha agregado el partido de manera exitosa';
    if ($local == $visitante) {
        $error = 'debes elegir 2 equipos diferentes';
    } else {
        if ($conexion -> query($accion)) {  $a = 1 ; } // se verifica que se hayan insertado los datos y da valor a la variable de gestion de mensajes
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Partido</title>
    <link rel="stylesheet" href="./stilo/style_crearpartido.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Oswald:wght@200..700&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
</head>
<body>
    
    <form class="formulario" method="POST">
        <h1>Registra Nuevo Partido</h1>

        <?php if (isset($exito) || isset($error)) { // se verifica que se hayan creado los mensajes de error o exito
        if ($a==0) { //segun el valor verifica si hubo error y muestra el mensaje correspondiente ?> 
        <p class="error"><?php echo $error ;?></p> 
        <?php }?>
        <?php if ($a==1) { //segun el valor verifica si hubo exito y muestra el mensaje correspondiente ?>
        <p class="error"><?php echo $exito ;?></p> 
        <?php } }?>

        <div class="informacion">
         <label for="local">local</label>
            <select name="local" required>
                <option value="" disabled selected></option>
                <?php 
                    $consulta = $conexion -> query("SELECT * FROM equipos") ;
                    while ($equipos = $consulta -> fetch_assoc()) {
                ?>
                <option value="<?php echo $equipos['id_equipos']; ?>"><?php echo $equipos['nombre']; ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="informacion">
         <label for="visitante">visitante</label>
         <select name="visitante" required>
                <option value="" disabled selected></option>
                <?php 
                    $consulta = $conexion -> query("SELECT * FROM equipos") ;
                    while ($equipos = $consulta -> fetch_assoc()) {
                ?>
                <option value="<?php echo $equipos['id_equipos']; ?>"><?php echo $equipos['nombre']; ?></option>
                <?php } ?>
            </select>
        </div>
        
        <div class="informacion">
         <label for="fecha">Fecha del partido</label>
         <input type="datetime-local" placeholder="fecha" name="fecha" required>
        </div>

        <input class="boton" type="submit" value="Guardar"> 

        <div class="botones">
         <a href="ome_futbol_pagina_admin.php">Inicio</a>
         <a class="admin" href="ome_futbol_CRUD.php">Seguir editando</a>
        </div>
    </form>

</body>
</html>

