<?php
session_start();
if (!isset($_SESSION["email"])) {
    header("Location: login.php");
    exit();
}

include("connection.php");
$con = connection();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cedula = mysqli_real_escape_string($con, $_POST["cedula"]);
    $primer_nombre = mysqli_real_escape_string($con, $_POST["primer_nombre"]);
    $segundo_nombre = mysqli_real_escape_string($con, $_POST["segundo_nombre"]);
    $primer_apellido = mysqli_real_escape_string($con, $_POST["primer_apellido"]);
    $segundo_apellido = mysqli_real_escape_string($con, $_POST["segundo_apellido"]);
    $email = mysqli_real_escape_string($con, $_POST["email"]);
    $password = mysqli_real_escape_string($con, $_POST["password"]);

    $sql = "UPDATE administradores SET
                primer_nombre='$primer_nombre',
                segundo_nombre='$segundo_nombre',
                primer_apellido='$primer_apellido',
                segundo_apellido='$segundo_apellido',
                email='$email',
                password='$password'
            WHERE cedula='$cedula'";

    $query = mysqli_query($con, $sql);
    header("Location: index.php");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>
