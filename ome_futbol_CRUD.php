<?php include ('./conexion/auto.php'); // incluye todo el codigo de la carpeta, la cual, verifica el inicio de sesion y cierra la misma en caso de accionarse?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./stylo_crud.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Oswald:wght@200..700&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
</head>
<body>

    <script type="text/javascript">
        function confirmacion (){ //funciom de confirmacion para eliminar X registro
            resultado = confirm("Estas seguro que deseas eliminar este registro?")
            if (resultado) { return true } else { return false }
        }
    </script>

    <header>
        <div class="descripcion">
            <h1>Aquí podrás añadir, modificar y eliminar equipos y partidos, gestionando su información de forma sencilla.</h1>
        </div>
    </header>

    <section class="seccion1">
     <div class="contenedores">
     <div class="tabla1">
     <div class="titulo2">
            <h3>EQUIPOS</h3>
        </div>
    <div class="posiciones1">
        <table>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>foto</th>
                    <th>Nombre</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <TBody>
                <?php
                    $resultado = $conexion -> query("SELECT * FROM equipos") ; // consulta de equipos
                    $i = 1 ; 
                    while($equipo = $resultado->fetch_assoc()) { //se recorren todos los equipos encontrados y se van mostrando la informacion de cada uno
                        // se define la informacion a mostrar
                        $id = $equipo['id_equipos'] ;
                        $foto = $equipo['foto'] ;
                        $nombre = $equipo["nombre"] ;
                ?>
                <tr>
                    <td><?php echo $id; // se muestra los valores consultados del equipo ?></td>
                    <td><img src="./<?php echo $foto ;?>" alt="foto_equipo"></td>
                    <td><?php echo $nombre; ?></td>
                    <td>
                        <a class="editar" href="ome_futbol_editar_equipo.php?id_equipos= <?php echo $equipo["id_equipos"] ; // boton de redireccion para editar informacion del equipo?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                        <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                        <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/></svg>
                        </a>
                        <a class="estadisticas" href="ome_futbol_gestion_jugadores.php?id= <?php echo $equipo["id_equipos"] ; ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-bar-chart" viewBox="0 0 16 16">
                        <path d="M4 11H2v3h2zm5-4H7v7h2zm5-5v12h-2V2zm-2-1a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1zM6 7a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1zm-5 4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1z"/></svg>
                        </a>
                        <a class="eliminar" href="ome_futbol_eliminar_equipo.php?id_equipos= <?php echo $equipo["id_equipos"] ; // boton de eliminacion del equipo, se acciona el escript con la funcion de confirmacion?>" onclick="return confirmacion()">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash3" viewBox="0 0 16 16">
                        <path d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47M8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5"/></svg>
                        </a>
                    </td>
                </tr>
                <?php $i++;} ?>
            </TBody>
        </table>
    </div>
     </div>

     <div class="tabla1">
       <div class="titulo2">
            <h3>PARTIDOS</h3>
        </div>
    <div class="posiciones1">
        <table>
            <thead>
                <tr>
                    <th>Partido</th>
                    <th>local</th>
                    <th>visitante</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <TBody>
                <?php
                    $resultadoJ = $conexion -> query("SELECT * FROM partidos") ; // consulta de los partidos
                    $i = 1 ;
                    while($partidos = $resultadoJ->fetch_assoc()) { // se recorren todos los partidos y se muestran
                        // se definen todos los valores a mostrar
                        $idPar = $partidos["id_partidos"] ;
                        $fecha = $partidos["fecha"] ;
                        $local = $partidos['id_local'] ;
                        $consultaL = $conexion -> query("SELECT nombre FROM equipos WHERE id_equipos = $local" ) ; // se crea una consulta para el nombre del equipo local
                        $nombreL = $consultaL -> fetch_assoc() ;
                        $nombre_local = $nombreL['nombre'] ;

                        $visitante = $partidos['id_visitante'] ;
                        $consultaV = $conexion -> query("SELECT nombre FROM equipos WHERE id_equipos = $visitante" ) ; // se crea una consulta para el nombre del equipo local
                        $nombreV = $consultaV -> fetch_assoc() ;
                        $nombre_visitante = $nombreV['nombre'] ;
                ?>
                <tr>
                    <td><?php echo $idPar; // se muestran los valores consultados de los partidosv?></td>
                    <td><?php echo $nombre_local ; ?></td>
                    <td><?php echo $nombre_visitante; ?></td>
                    <td><?php echo $fecha ; ?></td>
                    <td>
                        <a class="editar" href="ome_futbol_editar_partido.php?id= <?php echo $idPar ; // boton de redireccion para editar informacion del equipo ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                        <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                        <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/></svg>
                        </a>
                        <a class="eliminar" href="ome_futbol_eliminar_partido.php?id= <?php echo $idPar ; // boton de eliminacion del partido, se acciona el escript con la funcion de confirmacion?>" onclick="return confirmacion()">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash3" viewBox="0 0 16 16">
                        <path d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47M8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5"/></svg>
                        </a>
                        
                    </td>
                </tr>
                <?php $i++;} ?>
            </TBody>
        </table>
    </div>
       </div> 
     </div>
       
    <div class="boton">
        <a href="ome_futbol_crear_equipos.php">Agregar nuevo equipo</a> <!-- boton de creacion de equipo -->
        <a href="ome_futbol_crear_partido.php">Agregar nuevo partido</a> <!-- boton de creacion de partido -->
    </div>

    <a class='inicio' href="ome_futbol_pagina_admin.php">Inicio</a>
</html>