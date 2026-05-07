<?php

$conexion = mysqli_connect(
    "mysql-edwinagudelo.alwaysdata.net",
    "edwinagudelo",
    "clase1234",
    "edwinagudelo_gestionarticulos"
);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

?>