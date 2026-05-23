<?php
include ('./conexion/auto.php'); // incluye todo el codigo de la carpeta, la cual, verifica el inicio de sesion y cierra la misma en caso de accionarse
$id = $_GET['id_equipos']; // rescata la id del equipo mediante el metodo GET 
$consulta = $conexion -> query("SELECT * FROM equipos WHERE id_equipos = '$id'"); // se realiza la consulta del equipo a editar
$equipos = $consulta -> fetch_assoc(); // se ordenan los datos de la consulta
$a = 0 ;
if($_SERVER['REQUEST_METHOD'] == 'POST') { // se verifica si se mando informacion mediante el formulario
    // se definen todos los valores a insertar
    $nombre = $_POST['nombre'];
    $id_eq = $_POST['id_eq'] ;
    if ($equipos['foto'] == 'img/equipos/sin_foto_eq.png') {
        if (isset($_FILES['file'])) {
            $n_img = $_FILES['file']['name'] ;
            $archivo = $_FILES['file']['tmp_name'] ;
            $img = 'img/equipos/' . $n_img ;
            move_uploaded_file($archivo,"./img/equipos/$n_img") ;
        }else{
            $img = 'img/equipos/sin_foto_eq.png' ;
        }
        
    } else {
        if (isset($_FILES['file'])) {
            $n_img = $_FILES['file']['name'] ;
            $archivo = $_FILES['file']['tmp_name'] ;
            $img = 'img/equipos/' . $n_img ;
            move_uploaded_file($archivo,"./img/equipos/$n_img") ;
        }else{
            $img = 'img/equipos/sin_foto_eq.png' ;
        }
    }
    
    $consulta = "UPDATE equipos SET nombre = '$nombre' , foto = '$img', id_equipos = '$id_eq' WHERE id_equipos = '$id'"; // se define la actualizacion de datos
    if($conexion->query($consulta)) { // se verifica si se actualizaron los datos con exito o si ocurrio un error y se muestran los mensajes correspondientes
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
    <title>Editar Equipo</title>
    <link rel="stylesheet" href="./stilo/style_editarequipo.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Oswald:wght@200..700&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
</head>
<body>
    
    <form class="formulario" method="POST" enctype="multipart/form-data">
        <h1>Actualizar Datos</h1>
        <input type="hidden" name="id_eq" value="<?php echo $equipos['id_equipos'] ; // '*' = mediante la consulta se muestran los datos a actualizar ?>">
        <div class="informacion">
        <?php if (isset($exito) || isset($error)) { // se verifica que se hayan creado los mensajes de error o exito
            if ($a==0) { //segun el valor verifica si hubo error y muestra el mensaje correspondiente ?>
        <p class="error"><?php echo $error ;?></p> 
        <?php } if ($a==1) { //segun el valor verifica si hubo exito y muestra el mensaje correspondiente ?>
            <p class="error"><?php echo $exito ;?></p> 
        <?php } }?>
        <label for="nombre">Nombre</label>
        <div class="informacion">
            <label for="file">selecciona la imagen del equipo</label class='imagen'>
            <input type="file" placeholder="Ingresa la imagen del equipo" name="file" accept="image/png, image/jpeg" value="<?php echo $equipos['foto'];?>">
        </div>
        <input type="text" name="nombre" value="<?php echo $equipos['nombre']; // '*'-> ?>">
        </div>
        <input class="boton" type="submit" value="Actualizar"> 
        <div class="botones">
         <a href="ome_futbol_pagina_admin.php">Inicio</a>
         <a class="admin" href="ome_futbol_CRUD.php">seguir editando</a>
        </div>
    </form>
</body>
</html>