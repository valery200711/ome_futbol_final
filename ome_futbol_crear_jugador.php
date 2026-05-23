<?php 
include ('./conexion/auto.php'); // incluye todo el codigo de la carpeta, la cual, verifica el inicio de sesion y cierra la misma en caso de accionarse
$a = 0 ; //se crea una variable para el manejo de mensajes de exito o error
$w = false ; //se crea una variable para el manejo de una validacion adelante
$id = $_GET['id_eq'] ;
$equipos = $conexion -> query("SELECT * FROM equipos");
if ($_SERVER['REQUEST_METHOD'] === 'POST') { // se verifica si se mando informacion mediante el formulario
    // se definen los mensajes de exito y error
    $error = 'Error al agregar al jugador';
    $exito = 'Se ha agregado al jugador de manera exitosa';
    //se definen los datos a insertar en la base de datos
    $id_eq = $_POST['equipo'] ;
    $nombre = $_POST['nombre'];
    if ($_FILES['img']) {
        $n_img = $_FILES['img']['name'] ;
        $archivo = $_FILES['img']['tmp_name'] ;
        $img = 'img/jugadores/'.$n_img ;
        move_uploaded_file($archivo,"./img/jugadores/$n_img") ;
    }else{
        $img = 'img/jugadores/sin_foto_jg.png' ;
    } 
    $rol = $_POST['rol'] ;
    if ($_POST['capitan'] == "No") { // verifica que el dato de la informacion mandada en el formulario sea 'no' para no aplicar los filtros de verificacion
        $capitan = false ;
        $accion = "INSERT INTO jugadores (id_equipo, nombre, foto, rol ,capitan) VALUES ('$id_eq','$nombre','$img','$rol','$capitan')"; // inserta los datos a la base de datos
        if ($conexion -> query($accion)) { $a = 1 ;} // se verifica que se hayan insertado los datos y da valor a la variable que gestiona los mensajes
    } else {
        $verificar = $conexion -> query("SELECT capitan FROM jugadores WHERE id_equipo = $id_eq") ; // se realiza una consulta del valor: 'capitan' del equipo a agregar el jugador 
        while ($cap = $verificar -> fetch_assoc()) { // se recorren a todos los jugadores
            if($cap['capitan'] == 1 ) { // en caso de encontrar a un capitan se dara valor a una variable
                $w = true ;
            }
        }
        if ($w==false) { // se verifica que no se hayan encontrado capitanes en el equipo y agrega al jugador
            $capitan = true ;
            $accion = "INSERT INTO jugadores (id_equipo, nombre, foto, rol ,capitan) VALUES ('$id_eq','$nombre','$img','$rol','$capitan')"; // inserta los datos a la base de datos
            if ($conexion -> query($accion)) { // se verifica que se hayan insertado los datos y da valor a la variable que gestiona los mensajes
                $a = 1 ;
            }
        }else{
            $error = 'Ya existe un capitan en este equipo, no se puede agregar al jugador';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Jugadores</title>
    <link rel="stylesheet" href="./crear_jugador.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Oswald:wght@200..700&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">

</head>
<body>
    
    <form class="formulario" method="POST" enctype="multipart/form-data">
        <h1>Registra Nuevo jugador</h1>

        <?php if (isset($exito) || isset($error)) { // se verifica que se hayan creado los mensajes de error o exito
        if ($a==0) { //segun el valor verifica si hubo error y muestra el mensaje correspondiente ?>
        <p class="error"><?php echo $error ;?></p> 
        <?php }?>
        <?php if ($a==1) { //segun el valor verifica si hubo exito y muestra el mensaje correspondiente  ?>
        <p class="error"><?php echo $exito ;?></p> 
        <?php } }?>

        <div class="informacion">
         <input type="text" placeholder="Nombre" name="nombre" required> 
         <input type="hidden" name="equipo" value="<?php echo $id ;?>">
        </div>

        <div class="inforo">
            <label for="imagen">foto del jugador</label>
            <input type="file" placeholder="Ingresa la imagen del equipo" name="img" accept="image/png, image/jpeg" required>
        </div>

        <div class="info">
           <div class="infor">
             <label for="rol">Rol</label>
             <select name="rol" required>
             <option selected disabled></option>
             <option>Jugador</option>
             <option>Arquero</option>
             </select>
           </div>

           <div class="infor">
             <label for="capitan" required>Capitan</label><br>
             <select name="capitan">
             <option selected disabled></option>
             <option>No</option>
             <option>Si</option>
             </select>
             </div>
           </div>

        <input class="boton" type="submit" value="Guardar"> 

        <div class="botones">
         <a href="ome_futbol_pagina_admin.php">Inicio</a>
         <a class="admin" href="ome_futbol_gestion_jugadores.php?id= <?php echo $id ;?>">Seguir editando</a>
        </div>
    </form>

</body>
</html>