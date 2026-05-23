<?php
include ('./conexion/auto.php'); // incluye todo el codigo de la carpeta, la cual, verifica el inicio de sesion y cierra la misma en caso de accionarse
$idPar = $_GET['id']; //se rescata el id mediante el metodo GET 
$consulta = $conexion -> query("SELECT * FROM partidos WHERE id_partidos = '$idPar'"); // se crera una consulta de los partidos
$partidos = $consulta -> fetch_assoc(); //se organizan los datos consultados
$consultaL = $conexion -> query("SELECT * FROM equipos where id_equipos = $partidos[id_local]") ;
$nombreL = $consultaL -> fetch_assoc();
$consultaV = $conexion -> query("SELECT * FROM equipos where id_equipos = $partidos[id_visitante]") ;
$nombreV = $consultaV -> fetch_assoc();
$a = 0 ;
if($_SERVER['REQUEST_METHOD'] == 'POST') { // se verifica si se mando informacion mediante el formulario
    //se definen todos los datos a insertar
    $local = $_POST['local'] ;
    $visitante = $_POST['visitante'] ;
    $fecha = $_POST['fecha'] ;
    $consulta = "UPDATE partidos SET id_local = $local , id_visitante = $visitante , fecha = '$fecha' WHERE id_partidos = '$idPar'"; //se define los datos a actulizar
    if($conexion->query($consulta)) { // verifica si la actulizacion fue exitosa o si ocurrio un error y crea los mensajes correspondientes
        $exito = "partido modificado correctamente";
        $a = 1 ;
    }else {
        $error = 'Error al actualizar el partido';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar partido</title>
    <link rel="stylesheet" href="./stilo/style_editarpartido.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Oswald:wght@200..700&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
</head>
<body>
    
    <form class="formulario" method="post">
        <h1>Actualizar Datos</h1>
        <h2>!Importante, asegurate de que estes editando equipos de partidos en los que no se hayan manipuladoo con anterioridad para generar estadisticas!</h2>
        <input type="hidden" name="id_eq" value="<?php echo $idPar ; // se manda el valor rescatado ?>">

        <?php if (isset($exito) || isset($error)) { // se verifica que se hayan creado los mensajes de error o exito
            if ($a==0) {  ?>
        <p class="error"><?php echo $error ; //segun el valor verifica si hubo error y muestra el mensaje correspondiente ?></p>
        <?php } if ($a==1) {  ?>
        <p class="error"><?php echo $exito ; //segun el valor verifica si hubo exito y muestra el mensaje correspondiente ?></p>
        <?php } }?>

        <div class="informacion">
         <label for="local">Identificador local</label>
            <select name="local" required>
                <option class="desabilitado" value="" selected disabled> equipo local anterior: <?php echo $nombreL['nombre']; ?>... elige de nuevo</option>
                <?php 
                    $consulta = $conexion -> query("SELECT * FROM equipos ") ;
                    while ($equipos = $consulta -> fetch_assoc()) {
                ?>
                <option value="<?php echo $equipos['id_equipos']; ?>"><?php echo $equipos['nombre']; ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="informacion">
         <label for="visitante">Identificador visitante</label>
         <select name="visitante" required>
         <option class="desabilitado" value="" selected disabled>equipo visitante anterior: <?php echo $nombreV['nombre']; ?>... elige de nuevo</option>
                <?php 
                    $consulta = $conexion -> query("SELECT * FROM equipos") ;
                    while ($equipos = $consulta -> fetch_assoc()) {
                ?>
                <option value="<?php echo $equipos['id_equipos']; ?>"><?php echo $equipos['nombre']; ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="informacion">
         <label for="visitante">Fecha</label>
         <input type="datetime-local" name="fecha" value="<?php echo $partidos['fecha']; // '*' ->?>">
        </div>

        <input class="boton" type="submit" value="Actualizar">

        <div class="botones">
         <a href="ome_futbol_pagina_admin.php">Inicio</a>
         <a class="admin" href="ome_futbol_CRUD.php">Seguir Editando</a>
        </div>
    </form>
</body>
</html