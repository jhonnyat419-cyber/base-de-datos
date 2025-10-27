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

$sql = "SELECT * FROM administradores WHERE cedula='$cedula' LIMIT 1";
$query = mysqli_query($con, $sql);
$row = mysqli_fetch_array($query);
if (!$row) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Administrador</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="centered-card">
        <h2>Editar administrador</h2>
        <form action="edit_user.php" method="POST" class="form">
            <input type="hidden" name="cedula" value="<?= htmlspecialchars($row['cedula']) ?>">
            <input type="text" name="primer_nombre" placeholder="Primer nombre" value="<?= htmlspecialchars($row['primer_nombre']) ?>" required>
            <input type="text" name="segundo_nombre" placeholder="Segundo nombre" value="<?= htmlspecialchars($row['segundo_nombre']) ?>">
            <input type="text" name="primer_apellido" placeholder="Primer apellido" value="<?= htmlspecialchars($row['primer_apellido']) ?>" required>
            <input type="text" name="segundo_apellido" placeholder="Segundo apellido" value="<?= htmlspecialchars($row['segundo_apellido']) ?>">
            <input type="email" name="email" placeholder="Correo" value="<?= htmlspecialchars($row['email']) ?>" required>
            <input type="text" name="password" placeholder="Contraseña" value="<?= htmlspecialchars($row['password']) ?>" required>
            <input type="submit" value="Actualizar" class="btn">
        </form>
        <br>
        <a href="index.php" class="btn btn-ghost">← Volver</a>
    </div>
</body>
</html>
