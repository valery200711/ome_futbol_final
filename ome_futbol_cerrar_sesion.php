<?php
    // cierra las sesiones creadas previamente
    session_start();
    session_unset();
    session_destroy();
    
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style_salir.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Oswald:wght@200..700&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="main">
       <div class="mensaje">
         <h1>Hasta la proxima</h1>
         <a href="ome_futbol_pagina_principal.php">Inicio</a>
       </div>
       <img src="./img/logo3.png" alt="Logo_Ome_Futbol">
    </div>
</body>
</html>