<?php
//Pegar conexion
include('./conexion/all.php'); //incluye todo el codigo de el archivo, el cual verifica la conexion con la base de datos

if ($_SERVER['REQUEST_METHOD'] === "POST") { //verifica si se estan mandado datos mediante el formulario
    //se definene los datos enviados
    $usuario = $_POST['usu'];
    $contrasena = $_POST['cont'];
    $consulta = $conexion->query("SELECT * FROM cuentas WHERE contrasena = '$contrasena' AND usuario = '$usuario' ") ; // se hace una consulta a la base de datos el usuario y la contraseña enviados
    $usuarios = $consulta -> fetch_assoc(); // se organizan los datos
    if (isset($usuarios)) { // se verifica que el registro con los datos exista
        $_SESSION['user'] = $usuarios['usuario']; // se define un valor global para el usuario
        header('location: ome_futbol_bienvenida.php'); // redirige automaticamente a una pagina de bienvenida
        exit;
    } else {
        $error_admin = "usuario o contraseña incorrectas"; // se crea un mensaje de error
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio sesion</title>
    <link rel="stylesheet" href="./stilo/style_ini_sesion.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Oswald:wght@200..700&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
</head>

<body>
   <div class="informacion">
        <h1>Iniciar Sesión</h1>
       <div class="titulo">
       <h2>Ingresa a tu cuenta de</h2> 
       <h3>Ome Futbol</h3> 
       </div>
    </div>

    <form class="formulario" method="POST">
        <div class="informacion_for">
            <h2>Bienvenid@ de vuelta</h2>
          <h3>Ingresa tus datos para acceder</h3>
        </div>

        <?php if (isset($error_admin)) { // en caso de que el mensaje se haya creado se muestra indicando que hubo un problema para iniciar sesion ?>
            <p class="error"> </p> <?php echo $error_admin;
        } ?>

        <div class="info">
            <label for="">Usuario</label>
            <input type="text" name="usu" required>
        </div>
        <div class="info">
            <label for="">Contraseña</label>
            <input type="password" name="cont" required>
        </div>

        <button type="submit" class="boton">Iniciar Sesión</button>
    </form>

</body>

</html>