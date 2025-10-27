<?php
session_start();
if (!isset($_SESSION["email"])) {
    header("Location: login.php");
    exit();
}

include("connection.php");
$con = connection();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $primer_nombre = mysqli_real_escape_string($con, $_POST["primer_nombre"]);
    $segundo_nombre = mysqli_real_escape_string($con, $_POST["segundo_nombre"]);
    $primer_apellido = mysqli_real_escape_string($con, $_POST["primer_apellido"]);
    $segundo_apellido = mysqli_real_escape_string($con, $_POST["segundo_apellido"]);
    $cedula = mysqli_real_escape_string($con, $_POST["cedula"]);
    $email = mysqli_real_escape_string($con, $_POST["email"]);
    $password = mysqli_real_escape_string($con, $_POST["password"]);
    // Hashear la contraseña antes de guardar (mejora de seguridad). Esto mantiene compatibilidad
    // con entradas antiguas: login.php acepta contraseñas en texto plano o hasheadas.
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO administradores (primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, cedula, email, password)
        VALUES ('$primer_nombre', '$segundo_nombre', '$primer_apellido', '$segundo_apellido', '$cedula', '$email', '$hashed_password')";

    $query = mysqli_query($con, $sql);
    header("Location: index.php");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>
