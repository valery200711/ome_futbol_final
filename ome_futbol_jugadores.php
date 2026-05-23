<?php include ('./conexion/all.php'); //incluye todo el codigo de el archivo, el cual verifica la conexion con la base de datos ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./stilo/style_jugadores.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Oswald:wght@200..700&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
</head>
<body>

   <section class="seccion1">
   <div class="tabla1"> 
    <div class="titulo2">
        <h3>JUGADORES</h3>
    </div>

    <div class="table-cointainer">
    <div class="posiciones1">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Jugador</th>
                    <th>Nombre</th>
                    <th>Equipo</th>
                    <th>Rol</th>
                    <th></th>
                </tr>
            </thead>
            <TBody>
                <?php
                    $resultadoJ = $conexion -> query("SELECT * FROM jugadores") ; // se crea una consulta a todos los jugadores
                    $i = 1 ;
                    while($jugadores = $resultadoJ->fetch_assoc()) { // recorre a todos los jugadores y equipos del jugador para mostrarlos
                        // se definen todos los datos a mostrar y para generar una nueva consulta
                        $foto = $jugadores['foto'] ;
                        $nombre = $jugadores["nombre"] ;
                        $idEq = $jugadores["id_equipo"] ;
                        $rol = $jugadores["rol"] ;
                        $capitan = $jugadores["capitan"] ;
                        $resultadoEq = $conexion -> query("SELECT * FROM equipos where id_equipos = $idEq") ; // se crea una nueva consulta del equipo de cada jugador
                        $nombreEq = $resultadoEq -> fetch_assoc() ;
                        //se definen todos los datos a mostrar del equipo
                        $equipo = $nombreEq['nombre'] ;
                ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><img src="./<?php echo $foto; ?>" alt="foto_jugador"></td>
                    <td><?php echo $nombre; // '*' = se muestran los datos?></td>
                    <td><?php echo $equipo; // '*' -> ?></td>
                    <td><?php echo $rol; // '*' -> ?></td>
                    <td><?php if ($capitan) {echo "C.";}else{ echo " "; }; //se pregunta por el valor de capitan, en caso de ser capitan se muestra una incial que indica que es capitan ?></td>
                </tr>
                <?php $i++;} ?>
            </TBody>
        </table>
    </div>
    </div>
    
    </div>
   </section>

    <section class="seccion2">
    <div class="tabla">
        <div class="titulo3">
            <h3>JUGADORES CON ESTADÍSTICAS</h3>
        </div>

        <div class="table-cointaner">
        <div class="posiciones">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>JUGADOR</th>
                        <th>NOMBRE</th> 
                        <th>EQUIPO</th>
                        <th>ROL</th>
                        <th>GOLES</th>
                        <th>ASISTENCIAS</th>
                        <th>AMARILLAS</th>
                        <th>ROJAS</th>
                        <th>FALTAS</th>
                    </tr>
                </thead>
                <TBody>
                    <?php
                        $resultadoJ = $conexion -> query("SELECT * FROM estadisticas_totales") ; // se crea una consulta de los jugadores con estadisticas creadas
                        $i = 1 ;
                        while($jugadores = $resultadoJ->fetch_assoc()) { // se recorren todos los registros
                            //se definen todos los valores a mostar
                            $foto = $jugadores["foto"] ;
                            $nombre = $jugadores["jugador"] ;
                            $equipo = $jugadores["equipo"] ;
                            $rol = $jugadores["posicion"] ;
                            $gF = $jugadores["goles_hechos"] ;
                            $as = $jugadores["asistencias"] ;
                            $am = $jugadores["amarillas"] ;
                            $ro = $jugadores["rojas"] ;
                            $fa = $jugadores["faltas"];
                    ?>
                    <tr>
                        <td><?php echo $i; // '*' = se muestran los datos guardados?></td>
                        <td><img src="<?php echo $foto; ?>" alt="foto_jugador"></td>
                        <td><?php echo $nombre; // '*' -> ?></td>
                        <td><?php echo $equipo; // '*' -> ?></td>
                        <td><?php echo $rol; // '*' -> ?></td>
                        <td><?php echo $gF; // '*' -> ?></td>
                        <td><?php echo $as; // '*' -> ?></td>
                        <td><?php echo $am; // '*' -> ?></td>
                        <td><?php echo $ro; // '*' -> ?></td>
                        <td><?php echo $fa; // '*' -> ?></td>
                    </tr>
                    <?php $i++;} ?>
                </TBody>
            </table>
        </div>
        </div>
    </div>

    <a href="ome_futbol_pagina_principal.php">Inicio</a>
    </section>
</body>
</html>