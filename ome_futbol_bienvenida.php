<?php
include ('./conexion/auto.php'); // incluye todo el codigo de la carpeta, la cual, verifica el inicio de sesion y cierra la misma en caso de accionarse
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido</title>
    <link rel="stylesheet" href="./stilo/style_bienvenida.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Oswald:wght@200..700&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
</head>
<body>
    <section class="main">
        <img src="./img/logo3.png" alt="Logo_Ome_Futbol">
       <div class="art">
       <article class="contenido">
            <h2>Bienvenid@ <?php  echo $_SESSION['user'] ?>!</h2>
            <p>iniciaste sesión correctamente.</p>
        </article>
        <article class="botones">
        <a href="ome_futbol_pagina_admin.php">Inicio</a>
        <a href="ome_futbol_cerrar_sesion.php">Cerrar sesion</a>
        </article>
       </div>
    </section>
</body>
</html>
