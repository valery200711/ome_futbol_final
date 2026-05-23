<?php include ('./conexion/auto.php'); // incluye todo el codigo de la carpeta, la cual, verifica el inicio de sesion y cierra la misma en caso de accionarse ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estadisticas jugador</title>
    <link rel="stylesheet" href="style_estadisticasjug.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Oswald:wght@200..700&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
</head>
<body>
    <?php 
        $id = $_GET['id'] ; // se rescata la id del jugador a consultar mediante el metodo GET
        $jug =  $conexion -> query("SELECT * FROM jugadores WHERE id_jugadores = $id ") ;
        $jugador = $jug ->fetch_assoc() ;
        $nom = $jugador['nombre'] ;
        $id_eq = $jugador['id_equipo'] ;
        $resultadoJ = $conexion -> query("SELECT * FROM estadisticas_totales WHERE id_jugador = '$id' ") ; // se crea una consulta sobre las estadisticas totales del jugador
        if (!$resultadoJ -> fetch_assoc()){ // en caso de no encontrar registros se consultara el nombre del jugador
            
    ?>

    <section>
     <div class="i">
     <h1 class="inform" >Aun no hay informacion de: <?php echo  $jugador['nombre'] ; // se indica en pantalla que el jugador mo cuenta con estadisticas ?>.</h1>
     <div class="bot">
         <a href="ome_futbol_crear_estadisticas_partido.php?jug= <?php echo $id?>">Crear registro</a>
         <a href="ome_futbol_pagina_admin.php">Inicio</a>
         <a class="admin" href="ome_futbol_gestion_jugadores.php?id= <?php echo $id_eq ;?>">Seguir editando</a>
      </div>
     </div>
    </section>

    <?php } else {?>

    <section class="seccion1">
        <div class="tabla1">
        <div class="titulo2">
            <h3>ESTADÍSTICAS</h3>
        </div>
        <div class="posiciones1">
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Equipo</th>
                        <th>Rol</th>
                        <th>Partidos</th>
                        <th>Goles hechos</th>
                        <th>Asistencias</th>
                        <th>Amarillas</th>
                        <th>Rojas</th>
                    </tr>
                </thead>
                <TBody>
                    <?php // en caso de si encontar estadisticas se guardan y se muestran
                        $resultadoJ = $conexion -> query("SELECT * FROM estadisticas_totales WHERE id_jugador = '$id' ") ;
                        $jugadores = $resultadoJ->fetch_assoc() ;
                        // se definen todos los datos a mostrar
                        $nombre = $jugadores["jugador"] ;
                        $equipo = $jugadores["equipo"] ;
                        $rol = $jugadores["posicion"] ;
                        $par = $jugadores["partidos"] ;
                        $gF = $jugadores["goles_hechos"] ;
                        $as = $jugadores["asistencias"] ;
                        $am = $jugadores["amarillas"] ;
                        $ro = $jugadores["rojas"] ;
                    ?>
                    <tr>
                        <td><?php echo $nombre; // '*' = se muestran los datos guardados ?> </td>
                        <td><?php echo $equipo; // '*' -> ?></td>
                        <td><?php echo $rol; // '*' ->  ?></td>
                        <td><?php echo $par; // '*' -> ?></td>
                        <td><?php echo $gF; // '*' ->  ?></td>
                        <td><?php echo $as; // '*' ->  ?></td>
                        <td><?php echo $am; // '*' ->  ?></td>
                        <td><?php echo $ro; // '*' ->  ?></td>
                    </tr>
                    <?php ?>
                </TBody>
            </table>
        </div>
        </div>
    </section>
    
    <script type="text/javascript">
        function confirmacion (){  // funciom de confirmacion para eliminar X registro
            resultado = confirm("Estas seguro que deseas eliminar este registro?")
            if (resultado) { return true } else { return false }
        }
    </script>

    <section class="seccion2">
        <div class="tabla">
        <div class="titulo2">
            <h3>ESTADÍSTICAS DE PARTIDOS</h3>
        </div>
        <div class="posiciones">
            <table>
                <thead>
                    <tr>
                        <th># estadistica global</th>
                        <th># partido</th>
                        <th>Nombre</th>
                        <th>Goles</th>
                        <th>Faltas</th>
                        <th>Asistencias</th>
                        <th>Amarillas</th>
                        <th>Rojas</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <TBody>
                    <?php // y se muestran todos los registros de estadisticas que existan del jugador
                        // consulta de las estadisticas del jugador
                        $resultadoE = $conexion -> query("SELECT id_estadisticas_jugadores , id_jugador , nombre , id_partido as partido , goles , faltas , asistencias , tarjetas_amarillas , tarjetas_rojas FROM estadisticas_jugadores as ej join jugadores as j  on j.id_jugadores = ej.id_jugador WHERE id_jugador='$id' ") ;
                        while($jugador = $resultadoE->fetch_assoc()) { // se recorren todos los registros
                            // se define todos los datos a mostrar 
                            $idEst = $jugador["id_estadisticas_jugadores"] ;
                            $nombre = $jugador["nombre"] ;
                            $par = $jugador["partido"] ;
                            $gF = $jugador["goles"] ;
                            $fa = $jugador["faltas"] ;
                            $as = $jugador["asistencias"] ;
                            $am = $jugador["tarjetas_amarillas"] ;
                            $ro = $jugador["tarjetas_rojas"] ;
                    ?>
                    <tr>
                        <td><?php echo $idEst; // '*' = se muestran los datos guardados ?></td>
                        <td><?php echo $par; // '*' ->  ?></td>
                        <td><?php echo $nombre; // '*' ->  ?></td>
                        <td><?php echo $gF; // '*' ->  ?></td>
                        <td><?php echo $fa; // '*' ->  ?></td>
                        <td><?php echo $as; // '*' ->  ?></td>
                        <td><?php echo $am; // '*' ->  ?></td>
                        <td><?php echo $ro; // '*' -> ?></td>
                        <td>
                            <a class="editar" href="ome_futbol_editar_estadisticas_partido_jugador.php?jug= <?php echo $jugador['id_jugador']; ?>&part= <?php echo $par; // boton de redireccion para editar informacion de la estadisticas ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                            <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                            <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/></svg>
                            </a>

                            <a class="eliminar" href="ome_futbol_eliminar_estadistica_partido.php?est= <?php echo $idEst; ?>&jug=<?php echo $jugador['id_jugador'] ;  // boton de eliminacion de la estadistica, se acciona el escript con la funcion de confirmacion ?>" onclick="return confirmacion()">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash3" viewBox="0 0 16 16">
                            <path d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47M8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5"/></svg>
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </TBody>
            </table>
        </div>
        </div>

        <div class="boton">
        <a href="ome_futbol_crear_estadisticas_partido.php?jug= <?php echo $id;  // boton de creacion de estadistica?>">Crear registro</a>
        </div>

        <div class="botones">
            <a href="ome_futbol_pagina_admin.php">Inicio</a>
            <a class="admin" href="ome_futbol_gestion_jugadores.php?id= <?php echo $id_eq ;?>">Seguir editando</a>
        </div>
    </section>
     
     <?php }?>
</body>
</html