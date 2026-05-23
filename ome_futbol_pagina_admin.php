<?php
//Pegar conexion
include('./conexion/auto.php'); // incluye todo el codigo de la carpeta, la cual, verifica el inicio de sesion y cierra la misma en caso de accionarse
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./stilo/style_pag_admin.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Oswald:wght@200..700&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
</head>

<body>
<header>
            <div class="logo">
                <img class="logo_info" src="./img/logo3.png" alt="logo OME FUTBOL">
                <div class="logo_inicio">
                    <a class="admin" href="ome_futbol_cerrar_sesion.php">SALIR</a>
                    <a class="admin" href="ome_futbol_CRUD.php">EDITAR</a>
                    <a class="admin" href="ome_futbol_partidos.php">PARTIDOS</a>
                    <a class="admin" href="ome_futbol_jugadores.php">JUGADORES</a>
                </div>
            </div>
    </header>

    <div class="seccion-bienvenida">
        <div class="bienvenida">
            <img src="../ome_futbol_final/img/imagen-jugadores-removebg-preview.png" alt="">
            <div class="mensaje">
                <h2>Bienvenidos al Torneo Institucional de Fútbol 2024</h2>
                <p>Sigue cada partido, consulta los resultados actualizados, revisa las fechas de los encuentros y las tablas de posiciones en tiempo real. ¡No te pierdas ningún detalle de esta emocionante competencia!
                </p>

                <label>Conoce más</label>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-down-right-square" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M15 2a1 1 0 0 0-1-1H2a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1zM0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm5.854 3.146a.5.5 0 1 0-.708.708L9.243 9.95H6.475a.5.5 0 1 0 0 1h3.975a.5.5 0 0 0 .5-.5V6.475a.5.5 0 1 0-1 0v2.768z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="caracteristicas">
        <div class="contenido">
            <div class="titulo-caracteristicas">
                <h1>Mantente informado acerca de cada partido</h1>
            </div>
            <div class="tarjetas-caracteristicas">
                <div class="tarjeta">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-people-fill" viewBox="0 0 16 16">
                        <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6m-5.784 6A2.24 2.24 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.3 6.3 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1zM4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5"/>
                    </svg>
                    <label>Sobre equipos</label>
                </div>
                <div class="tarjeta">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-bar-chart-fill" viewBox="0 0 16 16">
                        <path d="M1 11a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1zm5-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1zm5-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1z"/>
                    </svg>
                    <label>Sobre estadisticas de los jugadores</label>
                </div>
                <div class="tarjeta">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-calendar-check" viewBox="0 0 16 16">
                        <path d="M10.854 7.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 9.793l2.646-2.647a.5.5 0 0 1 .708 0"/>
                        <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z"/>
                    </svg>
                    <label>Fechas actualizadas</label>
                </div>
            </div>
        </div>
    </div>

    <section class="seccion1">
        <h2 class="horario">PRÓXIMOS PARTIDOS</h2>
        <div class="partidos">
            <?php
            $consulta_par = "SELECT * FROM partidos_proximos having fecha order by fecha asc limit 3"; // se crea una consulta de proximos partidos con un limite de 3 registros
            $resultadoPA = $conexion->query($consulta_par);
            if ($resultadoPA->fetch_assoc()) { // se verifica que existan registros
                $resultadoPA = $conexion->query($consulta_par);
                while ($par = $resultadoPA->fetch_assoc()) { //se recorren los registros para mostrarlos
                    $consultaLocal = $conexion->query("SELECT nombre , foto FROM equipos WHERE id_equipos = $par[local]"); // se hace una consulta del nombre del equipo local
                    //se ordena y guarda la informacion
                    $nombreL = $consultaLocal->fetch_assoc();
                    $local = $nombreL['nombre'];
                    $foto_local = $nombreL['foto'];
                    $consultaVisitante = $conexion->query("SELECT nombre, foto FROM equipos WHERE id_equipos = $par[visitante]"); // se hace una consulta del nombre del equipo visitante
                    //se ordena y guarda la informacion
                    $nombreV = $consultaVisitante->fetch_assoc();
                    $visitante = $nombreV['nombre'];
                    $foto_visitante = $nombreV['foto'];
                    $fecha = $par['fecha'];
            ?>
                    <div class="contenedor">

                        <div class="titulo">
                            <h3>PRÓXIMO PARTIDO</h3>
                        </div>

                        <div class="equipos">
                            <div class="local_visitante">
                                <img src="<?php echo $foto_local; ?>" alt="foto_local">
                                <h3><?php echo $local; ?></h3>
                            </div>

                            <div class="fecha">
                                <h3>VS</h3>
                                <p><?php echo $fecha; ?></p>
                            </div>

                            <div class="local_visitante">
                                <img src="<?php echo $foto_visitante; ?>" alt="foto_visitante">
                                <h3><?php echo $visitante ?></h3>
                            </div>  
                        </div>
                    </div>
                <?php }

            } else { // en caso de no encontrar informacion se cargara este mensaje en la tabla?>
                <div class="info">
                    <h3>No hay partidos por el momento</h3>
                </div>
            <?php } ?>
        </div>
    </section>

    <section class="seccion2">
        <div class="tabla">

        <div class="titulo2">
            <h3>TABLA DE POSICIONES</h3>
        </div>
        <?php
        $resultadoP = $conexion->query("SELECT * FROM posiciones"); // se crea una consulta de las posiciones
        if ($resultadoP) { // en caso de encontrarse registros crea una tabla para mostrar los valores
        ?>
            <div class="posiciones">
                <table>
                    <thead>
                        <tr>
                            <th>POSICIÓN</th>
                            <th></th>
                            <th>EQUIPO</th>
                            <th>Pts</th>
                            <th>P</th>
                            <th>PG</th>
                            <th>PE</th>
                            <th>PD</th>
                            <th>GF</th>
                            <th>GC</th>
                        </tr>
                    </thead>
                    <TBody>

                        <?php
                        $i = 1;
                        while ($posciones = $resultadoP->fetch_assoc()) { // se recorren los valores a mostrar
                            // se guardan los valores a mostrar
                            $foto = $posciones['foto'];
                            $eq = $posciones["nombre"];
                            $pts = $posciones["puntos"];
                            $pj = $posciones["partidos_jugados"];
                            $pg = $posciones["partidos_ganados"];
                            $pe = $posciones["partidos_empatados"];
                            $pd = $posciones["partidos_perdidos"];
                            $goles_F = $posciones["goles_favor"];
                            //pregunta si los goles a favor y en contra estan definidos, en caso de no ser asi su valor sera 0
                            if (!$goles_F) { 
                                $goles_F = 0;
                            };
                            $goles_C = $posciones["goles_contra"];
                            if (!$goles_C) {
                                $goles_C = 0;
                            };
                        ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td><img src="./<?php echo $foto; ?>" alt="foto_equipo"></td>
                                <td><?php echo $eq; // '*' = se muestran los datos guardados ?></td>
                                <td><?php echo $pts; // '*' -> ?></td>
                                <td><?php echo $pj; // '*' -> ?></td>
                                <td><?php echo $pg; // '*' -> ?></td>
                                <td><?php echo $pe; // '*' -> ?></td>
                                <td><?php echo $pd; // '*' -> ?></td>
                                <td><?php echo $goles_F; // '*' -> ?></td>
                                <td><?php echo $goles_C; // '*' ->
                                    $i++;
                                } ?></td>
                            </tr>
                    </TBody>
                </table>
            <?php } else { // en caso de no encontrarsen valores mostrara un mensaje diciendo que aun no se encuentra activo el torneo?> 
                <div class="posiciones_F">
                    <p><b>Tabla de posiciones</b></p>
                    <h3>El torneo no se encuentra activo en este momento</h3>
                </div>
            <?php } ?>
            </div>
        </div>
    </section>

    <section class="seccion3">

        <div class="goleadores">
        <div class="titulo3">
            <h3>TABLA DE GOLEADORES</h3>
        </div>
            <?php
            $resultadoG = $conexion->query("SELECT * FROM goleadores"); // se hace una consulta de los goleadores
            if ($resultadoG) { // en caso de encontrarse registros crea una tabla para mostrar los valores
            ?>
                <table>
                    <thead>
                        <tr>
                            <th>POSICIÓN</th>
                            <th></th>
                            <th>EQUIPO</th>
                            <th>JUGADOR</th>
                            <th>GOLES</th>

                        </tr>
                    </thead>
                    <TBody>
                        <?php
                        $i = 1;
                        while ($goleadores = $resultadoG->fetch_assoc()) { // se recorren todos los valores a mostrar
                            // se guardan los valores a mostrar
                            $nombreG = $goleadores['jugador'];
                            $imagen = $goleadores['foto'];
                            $equipoG = $goleadores['equipo'];
                            $golesG = $goleadores['goles'];
                        ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td><img src="./<?php echo $imagen ;?>" alt="foto_jugador"></td>
                                <td><?php echo $equipoG; // '*' = se muestran los datos guardados ?></td>
                                <td><?php echo $nombreG; // '*' -> ?></td>
                                <td><?php echo $golesG; // '*' ->
                                    $i++;
                                } ?></td>
                            </tr>
                    </TBody>
                </table>
            <?php } else { ?>
                <div class="posiciones_F">
                    <p><b>Tabla de posiciones</b></p>
                    <h3>El torneo no se encuentra activo en este momento</h3>
                </div>
            <?php } ?>
        </div>

        <div class="arqueros">
        <div class="titulo3">
            <h3>MALLAS MENOS GOLEADAS</h3>
        </div>
            <?php
            $resultadoA = $conexion->query("SELECT * FROM arqueros"); // se crea una consulta de los equipos menos goleados
            if ($resultadoA) { // en caso de encontrarse registros crea una tabla para mostrar los valores
            ?>
                <table>
                    <thead>
                        <tr>
                            <th>POSICIÓN</th>
                            <th></th>
                            <th>EQUIPO</th>
                            <th>GOLES RECIBIDOS</th>
                        </tr>
                    </thead>

                    <TBody>
                        <?php
                        $i = 1;
                        while ($arqueros = $resultadoA->fetch_assoc()) { //se recorrern los valores a mostrar
                            //se guardan los valores
                            $foto = $arqueros['foto'];
                            $equipoA = $arqueros['nombre'];
                            $golesR = $arqueros['goles'];
                            //pregunta si los goles estan definidos, en caso de no ser asi su valor sera 0
                            if (!$golesR) {
                                $golesR = 0 ;
                            }
                        ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <th><img src="<?php echo $foto; ?>" alt="foto_equipo"></th>
                                <td><?php echo $equipoA; ?></td>
                                <td><?php echo $golesR;
                                    $i++;
                                } ?></td>
                            </tr>

                    </TBody>
                </table>

            <?php } else { ?>
                <div class="posiciones_F">
                    <p><b>Tabla de posiciones</b></p>
                    <h3>El torneo no se encuentra activo en este momento</h3>
                </div>
            <?php } ?>
        </div>

    </section>

    <footer class="footer">
        <div class="footer-logo">
            <div class="logo"></div>
            <label>© 2024 OmeFutbol</label>
        </div>
        <div class="msj">
            <h1>Contáctanos:</h1>
        </div>
        <div class="redes-sociales">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-instagram" viewBox="0 0 16 16">
                <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.9 3.9 0 0 0-1.417.923A3.9 3.9 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.9 3.9 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.9 3.9 0 0 0-.923-1.417A3.9 3.9 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599s.453.546.598.92c.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.5 2.5 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.5 2.5 0 0 1-.92-.598 2.5 2.5 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233s.008-2.388.046-3.231c.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92s.546-.453.92-.598c.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92m-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217m0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334"/>
            </svg>

            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-twitter-x" viewBox="0 0 16 16">
                <path d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.601.75Zm-.86 13.028h1.36L4.323 2.145H2.865z"/>
            </svg>

            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-whatsapp" viewBox="0 0 16 16">
                <path d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592m3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.73.73 0 0 0-.529.247c-.182.198-.691.677-.691 1.654s.71 1.916.81 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232"/>
            </svg>

            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-envelope" viewBox="0 0 16 16">
                <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1zm13 2.383-4.708 2.825L15 11.105zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741M1 11.105l4.708-2.897L1 5.383z"/>
            </svg>
        </div>

    </footer>

</body>
</html>
