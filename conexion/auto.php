<?php

include ('./conexion/all.php'); //Pegar conexion que valida que se este conectando exitosamente


if (!isset($_SESSION['user'])) { //verificar si se inicio sesión con una cuenta admin
    header('location: ome_futbol_pagina_principal.php');
    exit;
}

if (isset($_POST['cerrar'])) { //cierre de sesion de la cuenta de admin
    session_destroy();
    session_unset();
    header('location: ome_futbol_pagina_principal.php') ;
}

?>