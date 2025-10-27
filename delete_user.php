<?php
session_start();
if (!isset($_SESSION["email"])) {
    header("Location: login.php");
    exit();
}

include("connection.php");
$con = connection();

if (!isset($_GET['cedula'])) {
    header("Location: index.php");
    exit();
}

$cedula = mysqli_real_escape_string($con, $_GET['cedula']);

$sql = "DELETE FROM administradores WHERE cedula='$cedula'";
$query = mysqli_query($con, $sql);

header("Location: index.php");
exit();
?>
