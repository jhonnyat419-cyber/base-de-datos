<?php
function connection() {
    $host = "localhost";
    $user = "root";
    $pass = "";
    $bd   = "crud_admin";

    // Crear conexión
    $con = mysqli_connect($host, $user, $pass, $bd);

    // Verificar conexión
    if (!$con) {
        die("Error de conexión: " . mysqli_connect_error());
    }

    return $con;
}
?>
