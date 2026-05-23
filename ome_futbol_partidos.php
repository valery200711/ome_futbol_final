<?php include ('./conexion/all.php'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./stilo/style_partidos.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Oswald:wght@200..700&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
</head>
<body>

    <div class="contenedores">
    <div class="tabla">

<div class="titulo2">
  <h3>PARTIDOS JUGADOS</h3>
</div>
<div class="posiciones">
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Fecha y hora</th>
            <th>Local</th>
            <th>GL</th>
            <th>Visitante</th>
            <th>GV</th>
        </tr>
    </thead>
    <TBody>
        <?php
            $consultaPar = $conexion -> query("SELECT * FROM partidos WHERE fecha < CURDATE() " ) ; // se crea una consultade partidos que ya se hayan jugado
            $i = 1 ;
            while($partidos = $consultaPar->fetch_assoc()) { //se recorren todos los partidos jugados
                //se guardan todos los datos a mostrar
                $idPar = $partidos['id_partidos'] ;
                $consultaLocal = $conexion -> query("SELECT nombre,foto FROM equipos WHERE id_equipos = $partidos[id_local]" ) ; // se crea una consulta para el nombre del equipo local
                $nombreL = $consultaLocal -> fetch_assoc() ;
                $local = $nombreL['nombre'] ;
                $foto_local = $nombreL['foto'] ;
                $consultaVisitante = $conexion -> query("SELECT nombre,foto FROM equipos WHERE id_equipos = $partidos[id_visitante]" ) ; // se crea una consulta para el nombre del equipo visitante
                $nombreV = $consultaVisitante -> fetch_assoc() ;
                $visitante = $nombreV['nombre'] ;
                $foto_visitante = $nombreV['foto'] ;
                $fecha = $partidos['fecha'] ;
        ?>
        <tr>
            <td><?php echo $i ;?></td>
            <td><?php echo $fecha ;?></td> 
            <td>
                <img src="<?php echo $foto_local; ?>" alt="foto_local">
                <?php echo $local ;?>
            </td>
            <td><?php 
                // se crea una consulta para calcular los goles del equipo local
                $consultaGolLocal = $conexion -> query("select id_equipos , sum(goles) as goles from estadisticas_jugadores AS EJ JOIN jugadores AS J ON J.id_jugadores = EJ.id_jugador JOIN equipos AS E ON J.id_equipo = E.id_equipos where id_partido = $idPar AND id_equipos = $partidos[id_local] group by id_equipos" ) ;
                $GolLocal = $consultaGolLocal -> fetch_assoc() ;
                if ($GolLocal) { $resultadoLocal = $GolLocal['goles'] ; }else{ $resultadoLocal = 0 ; } // se verifica que los goles esten definidos y en caso de no estarlo seran 0
                echo $resultadoLocal ;
            ?></td>
           <td>
                <img src="<?php echo $foto_visitante; ?>" alt="foto_visitante">
                <?php echo $visitante ;?>
            </td>
            <td><?php 
                // se crea una consulta para calcular los goles del equipo visitante
                $consultaGolVisitante = $conexion -> query("select id_equipos , sum(goles) as goles from estadisticas_jugadores AS EJ JOIN jugadores AS J ON J.id_jugadores = EJ.id_jugador JOIN equipos AS E ON J.id_equipo = E.id_equipos where id_partido = $idPar AND id_equipos = $partidos[id_visitante] group by id_equipos" ) ;
                $GolVisitante = $consultaGolVisitante -> fetch_assoc() ;
                if ($GolVisitante) { $resultadoVisitante = $GolVisitante['goles'] ;  }else{ $resultadoVisitante = 0 ; } // se verifica que los goles esten definidos y en caso de no estarlo seran 0
                echo $resultadoVisitante ;
            ?></td>
        </tr>    
        <?php $i++ ; };?>
    </TBody>
</table>
</div>
</div>

<div class="tabla">
<div class="titulo2">
  <h3>PARTIDOS POR JUGAR</h3>
</div>
<div class="posiciones">
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Fecha</th>
            <th>Local</th>
            <th>Visitante</th>
        </tr>
    </thead>
    <TBody>
        <?php
            $i = 1 ;
            $consultaPar = $conexion -> query("SELECT * FROM partidos WHERE fecha >= CURDATE() HAVING fecha order by fecha asc" ) ; // se crea una consulta de los partidos proximos a jugar
            while($partidos = $consultaPar->fetch_assoc()) { // se recorren los partidos
                //se guarda la informacion a mostrar
                $idPar = $partidos['id_partidos'] ;
                $consultaLocal = $conexion -> query("SELECT nombre,foto FROM equipos WHERE id_equipos = $partidos[id_local]" ) ; // se crea una consulta para el nombre del equipo local
                $nombreL = $consultaLocal -> fetch_assoc() ;
                $local = $nombreL['nombre'] ;
                $foto_local = $nombreL['foto'] ;
                $consultaVisitante = $conexion -> query("SELECT nombre,foto FROM equipos WHERE id_equipos = $partidos[id_visitante]" ) ; // se crea una consulta para el nombre del equipo visitante
                $nombreV = $consultaVisitante -> fetch_assoc() ;
                $visitante = $nombreV['nombre'] ;
                $foto_visitante = $nombreV['foto'] ;
                $fecha = $partidos['fecha'] ;
        ?>
        <tr>
            <td><?php echo $i ;?></td>
            <td><?php echo $fecha ;?></td>
            <td>
                <img src="<?php echo $foto_local; ?>" alt="foto_local">
                <?php echo $local ;?>
            </td>
            <td>
                <img src="<?php echo $foto_visitante; ?>" alt="foto_visitante">
                <?php echo $visitante ;?>
            </td>
        </tr>
        <?php $i++;} ?>
    </TBody>
</table>
</div>
</div>
    </div>

    <a href="ome_futbol_pagina_principal.php">Inicio</a>

</body>
</html>