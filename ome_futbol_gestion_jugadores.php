<?php include ('./conexion/auto.php'); // incluye todo el codigo de la carpeta, la cual, verifica el inicio de sesion y cierra la misma en caso de accionarse?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./style_gestion_jugadores.css">
    <title>Gestion de equipo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Oswald:wght@200..700&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
</head>
<body>
    
<section class="seccion2">
    <div class="tabla">
        <div class="titulo3">
            <h3>JUGADORES</h3>
        </div>
        <div class="posiciones">
            <?php  
                $id = $_GET['id'];
                $resultadoJ = $conexion -> query("SELECT * FROM jugadores where id_equipo = '$id'") ; // consulta de jugadores
                if ($resultadoJ -> fetch_assoc() == true) {
            ?>
            <table>
                <thead>
                    <tr>
                        <th>Identificador</th>
                        <th>jugador</th>
                        <th>Nombre</th>
                        <th>Equipo</th>
                        <th>Rol</th>
                        <th>Capitan</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <TBody>
                    <?php
                        
                        $resultadoJ = $conexion -> query("SELECT * FROM jugadores where id_equipo = '$id'") ; // consulta de jugadores
                        while($jugadores = $resultadoJ->fetch_assoc()) { // se recorren todos los partidos y se muestran
                            // se definen todos los valores a mostrar
                            $id_jugador = $jugadores['id_jugadores'] ;
                            $foto = $jugadores['foto'];
                            $nombre = $jugadores["nombre"] ;
                            $equipo = $jugadores["id_equipo"] ;
                            $rol = $jugadores["rol"] ;
                            $capitan = $jugadores["capitan"] ;
                    ?>
                    <tr>
                        <td><?php echo $id_jugador; ?></td>
                        <td><img src="./<?php echo $foto; ?>" alt="foto_jugador"></td>
                        <td><?php echo $nombre; //se muestran toda la informacion consultada de los jugadores ?></td>
                        <td><?php echo $equipo; ?></td>
                        <td><?php echo $rol; ?></td>
                        <td><?php if ($capitan) {echo "verdadero";}else{ echo "falso"; }; //pregunta por la informacion de la variable y muestra un mensaje segun lo recibido ?></td>
                        <td>
                            <a class="editar" href="ome_futbol_editar_jugador.php?id= <?php echo $jugadores['id_jugadores'] ; // boton de redireccion para editar informacion del jugador?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                            <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                            <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/></svg>
                            </a>

                            <a class="estadisticas" href="ome_futbol_estadisticas_jugador.php?id= <?php echo $jugadores['id_jugadores']?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-bar-chart" viewBox="0 0 16 16">
                            <path d="M4 11H2v3h2zm5-4H7v7h2zm5-5v12h-2V2zm-2-1a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1zM6 7a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1zm-5 4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1z"/></svg>
                            </a>

                            <a class="eliminar" href="ome_futbol_eliminar_jugador.php?id= <?php echo $jugadores['id_jugadores'] ; // boton de eliminacion del jugador, se acciona el escript con la funcion de confirmacion?>" onclick="return confirmacion()">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash3" viewBox="0 0 16 16">
                            <path d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47M8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5"/></svg>
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </TBody>
            </table>
        </div>
            <?php }else{
                ?>
                <h2>No hay jugadores registrados en el equipo</h2>
            <?php } ?>
    </div>
        <div class="botones">
        <a href="ome_futbol_crear_jugador.php?id_eq= <?php echo $id ;?>"> Agregar nuevo jugador</a>
        <a class="admin" href="ome_futbol_CRUD.php">Seguir editando</a>
        <a href="ome_futbol_pagina_admin.php">Inicio</a>
    </div>
</section>

</body>
</html>