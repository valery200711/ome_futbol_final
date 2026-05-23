<?php
$conexion = new mysqli("localhost", "root", "", "ome_futbol"); // se crea la conexion usando los datos: nombre del servidor, usuario, contraseña y nombre de la base de datos a usar
if ($conexion->connect_errno) { // se comprueba la conexion, en caso de no conectarse se cancelara la ejecucion del codigo y mostrara un mensaje de error con el problema
    echo "no se pudo conectar con el servidor, reintentalo mas tarde", "<br>";
    die("error: " . $conexion->connect_errno);
}else{
    session_start(); // continua con los datos ya cargados en otras sesiones
}

?>