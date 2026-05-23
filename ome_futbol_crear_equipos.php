<?php
include ('./conexion/auto.php'); // incluye todo el codigo de la carpeta, la cual, verifica el inicio de sesion y cierra la misma en caso de accionarse

$a = 0 ; //se crea una variable para el manejo de mensajes de exito o error
if ($_SERVER['REQUEST_METHOD'] === 'POST') { // se valida que se haya mandado informacion mediante el formulario
    $nombre = $_POST['name'];
    if (isset($_FILES['file'])) {
        $n_img = $_FILES['file']['name'] ;
        $archivo = $_FILES['file']['tmp_name'] ;
        $img = 'img/equipos/' . $n_img ;
        move_uploaded_file($archivo,"./img/equipos/$n_img") ;
    }else{
        $img = 'img/equipos/sin_foto_eq.png' ;
    }
    $accion = "INSERT INTO Equipos(nombre,foto) VALUES ('$nombre','$img')"; // se inserta la informacion a la base de datos
    
    $exito = 'Se ha agregado el equipo de manera exitosa';
    if ($conexion -> query($accion)) { // se valida que se haya insertado informacion a la base de datos y muestra un mensaje de exito en caso de que si se haya insertado o uno de error en caso de no insertarse
        $a = 1 ;
        $consulta = $conexion -> query("SELECT * FROM equipos WHERE nombre = '$nombre'");
        $equipo = $consulta -> fetch_assoc() ;
        $id = $equipo['id_equipos'];
    }else{
        $consulta = $conexion -> query("SELECT * FROM equipos WHERE nombre = '$nombre'");
        if ($consulta -> fetch_assoc()) {
            $a = 2 ;
            $error = 'el equipo ya existe'; 
        }else{
            $a = 2 ;
            $error = 'error al agregar equipo'; 
        }   
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear equipos</title>
    <link rel="stylesheet" href="./stilo/style_editarequipo.css">
</head>
<body>
    
    <form class="formulario" method="POST" enctype="multipart/form-data">
        <h1>Registra Nuevo Equipo</h1>

        <?php if (isset($exito) || isset($error)) { // verifica que se hayan creado los mensajes de error o exito
        if ($a==2) { //segun el valor verifica si hubo error y muestra el mensaje correspondiente   ?>
        <p class="mensaje"><?php echo $error ; ?></p> 
        <?php }?>
        <?php if ($a==1) { //segun el valor verifica si hubo exito y muestra el mensaje correspondiente ?>
        <p class="mensaje"><?php echo $exito ;?></p> 
        <?php } }?>

        <div class="informacion">
         <input type="text" placeholder="Ingresa El Nombre Del Equipo" name="name">
        </div>

        <div class="informacion">
            <label for="imagen">selecciona la imagen del equipo</label class='imagen'>
            <input type="file" name="file" accept="image/png,image/jpeg" required>
        </div>


        <input class="boton" type="submit" value="Guardar">  

        <div class="botones">
         <a href="ome_futbol_pagina_admin.php">Inicio</a>
         <?php if ($a==1) { ?>
         <a href="ome_futbol_gestion_jugadores.php?id= <?php echo $id?>"> gestionar equipo </a>
         <?php }?>
         <a class="admin" href="ome_futbol_CRUD.php">Seguir editando</a>
        </div>
    </form>

</body>
</html>

