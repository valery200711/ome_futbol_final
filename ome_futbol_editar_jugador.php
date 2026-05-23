<?php
include ('./conexion/auto.php'); // incluye todo el codigo de la carpeta, la cual, verifica el inicio de sesion y cierra la misma en caso de accionarse
$id = $_GET['id']; // se rescata el id del jugador mediante el metodo GET
$resultado = $conexion -> query("SELECT * FROM jugadores WHERE id_jugadores = '$id'"); // se crea una consulta del jugador
$jugadores = $resultado -> fetch_assoc(); // se organizan los datos de la consulta
$id_eq = $jugadores['id_equipo'] ;
$a = 0 ; //se crea una variable para el manejo de mensajes de exito o error
$w = 0 ; //se crea una variable para el manejo la validacion en el campo 'capitanes'
if($_SERVER['REQUEST_METHOD'] == 'POST') {    
    if (!isset($_POST['nombre'],$_POST['equipo'] ,$_POST['rol'],$_POST['capitan'])) { // se verifica si se mando informacion incompleta mediante el formulario
        $error = "debes rellenar toda la informacion" ; // define el mensaje de error
    } else {
        //define toda la informacion a actualizar
        $nombre = $_POST['nombre'] ;
        $equipo = $_POST['equipo'] ;
        $rol = $_POST['rol'] ;
        if ($_POST['capitan'] == "No") { // pregunta por el campo capitan y en caso de que su contenido sea 'No' se salta las validaciones para el capitan 
            $capitan = false ;
            if ($jugadores['foto'] == 'img/equipos/sin_foto_eq.png') {
                if ($_POST['imagen']) {
                    $n_img = $_FILES['imagen']['name'] ;
                    $archivo = $_FILES['imagen']['tmp_name'] ;
                    $img = 'img/jugadores/'.$n_img ;
                    move_uploaded_file($archivo,"./img/jugadores/$n_img") ;
                }else{
                    $img = 'img/equipos/sin_foto_eq.png' ;
                }
            } else {
                if ($_POST['imagen']) {
                    $n_img = $_FILES['imagen']['name'] ;
                    $archivo = $_FILES['imagen']['tmp_name'] ;
                    $img = 'img/jugadores/'.$n_img ;
                    move_uploaded_file($archivo,"./img/jugadores/$n_img") ;
                    unlink('./'.$equipos['foto']) ;
                }else{
                    $img = 'img/equipos/sin_foto_eq.png' ;
                }
            }
            $consulta = "UPDATE jugadores SET nombre = '$nombre' ,foto = '$img' id_equipo = '$equipo' , rol='$rol', capitan = '$capitan' WHERE id_jugadores = '$id'"; // se actualiza la informacion 
                if ($conexion -> query($consulta)) { // se verifica si se actualizo con exito, crea el mensaje correspondiente y se le asigna un valor a la variable que gestiona los mensajes de error y exito
                    $exito = "jugador modificado correctamente";
                    $a = 1 ;
                }
        } else {
            $verificar = $conexion -> query("SELECT * FROM jugadores WHERE id_equipo = '$equipo'") ; // se crea una consulta de los jugadores del equipo del jugador a actualizar
            while ($cap = $verificar -> fetch_assoc()) { // se recorre los jugadores del mismo equipo
                if ($cap['capitan'] == true && $cap['id_jugadores'] != $id  ) { $w = true ;} // se verifica que no exista otro capitan 
            }
            if ($w) { // en caso de exitir otro capitan se define el mensaje de error
                $error = "error al actualizar al jugador" ;
            }else{
                $capitan = true ;
                if ($jugadores['foto'] == 'img/equipos/sin_foto_eq.png') {
                    if ($_FILES['imagen']) {
                        $n_img = $_FILES['imagen']['name'] ;
                        $archivo = $_FILES['imagen']['tmp_name'] ;
                        $img = 'img/jugadores/'.$n_img ;
                        move_uploaded_file($archivo,"./img/jugadores/$n_img") ;
                    }else{
                        $img = 'img/jugadores/sin_foto_jg.png' ;
                    }
                } else {
                    if ($_FILES['imagen']) {
                        $n_img = $_FILES['imagen']['name'] ;
                        $archivo = $_FILES['imagen']['tmp_name'] ;
                        $img = 'img/jugadores/'.$n_img ;
                        move_uploaded_file($archivo,"./img/jugadores/$n_img") ;
                    }else{
                        $img = 'img/jugadores/sin_foto_jg.png' ;
                    }
                }
                $consulta = "UPDATE jugadores SET nombre = '$nombre' ,foto = '$img', id_equipo = '$equipo' , rol='$rol', capitan = '$capitan' WHERE id_jugadores = '$id'"; // se define los datos a actualizar 
                if ($conexion -> query($consulta)) { // se verifica si se actualizo con exito, crea el mensaje correspondiente y se le asigna un valor a la variable que gestiona los mensajes de error y exito
                    $exito = "jugador modificado correctamente";
                    $a = 1 ;
                }
            }
        }
    }    
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Jugar</title>
    <link rel="stylesheet" href="./stilo/style_editarjugador.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Oswald:wght@200..700&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
</head>
<body>
    

    <form class="formulario" method="POST" enctype="multipart/form-data">
       <div class="informe">


       <h1>Actualizar Datos</h1>
        <div class="dato">
         <p>Los valores por defecto son los originales, sin embargo deberas seleccionar los valores de rol y capitan de nuevo para actualizar</p>
        </div>
       </div>

       
       <?php if (isset($exito) || isset($error)) { // se verifica que se hayan creado los mensajes de error o exito
        if ($a==0) { //segun el valor verifica si hubo error y muestra el mensaje correspondiente ?>
        <p class="error"><?php echo $error ;?></p> 
        <?php }?>
        <?php if ($a==1) { //segun el valor verifica si hubo exito y muestra el mensaje correspondiente ?>
        <p class="error"><?php echo $exito ;?></p> 
        <?php } }?>

        <input type="hidden" name="id_J" value="<?php echo $jugadores['id_jugadores'] ; // '*' = mediante la consulta se muestran los datos a actualizar?>" required>

        <div class="informacion">
         <label for="nombre">Nombre</label>
         <input type="text" name="nombre" value="<?php echo $jugadores['nombre'] ; // '*' ->?>" required>
        </div>

        <div class="informacion">
            <label for="imagen">selecciona la imagen del jugador</label class='imagen'>
            <input type="file" placeholder="Ingresa la imagen del equipo" name="imagen" accept="image/png, image/jpeg" value="<?php echo $equipos['foto'];?>">
        </div>

        <div class="info">
            <div class="infor">
               <label for="rol">Rol</label>
               <select name="rol" place required>
                 <option value="<?php echo $jugadores['rol'] ;?>" selected disabled><?php echo $jugadores['rol'] // '*' ->; ?></option>
                 <option>Jugador</option>
                 <option>Arquero</option>
               </select>
            </div>
            <div class="infor">
               <label for="capitan">Capitan</label>
               <select name="capitan" required>
                 <option value="<?php echo $jugadores['capitan']?>" selected disabled><?php if ($jugadores['capitan']) { echo "si" ; } else { echo "no" ; } // '*' ->?></option>
                 <option>No</option>
                 <option>Si</option>
               </select>
            </div>
        </div>
        <input class="boton" type="submit" value="Actualizar"> 

        <div class="botones">
         <a href="ome_futbol_pagina_admin.php">Inicio</a>
         <a class="admin" href="ome_futbol_gestion_jugadores.php?id= <?php echo $id_eq ;?>">Seguir editando</a>
        </div>
    </form>
</body>
</html>