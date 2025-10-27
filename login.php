<?php
session_start();
include("connection.php");
$con = connection();
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Limpiar los datos ingresados
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    // Consulta segura
    $stmt = mysqli_prepare($con, "SELECT password FROM administradores WHERE email = ? LIMIT 1");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        // Verificar si existe el usuario
        if ($row = mysqli_fetch_assoc($result)) {
            $db_password = $row['password'];

            // Verificar la contraseña
            if (password_verify($password, $db_password) || $password === $db_password) {
                $_SESSION["email"] = $email;
                header("Location: index.php");
                exit();
            } else {
                $error = "Correo o contraseña incorrectos";
            }
        } else {
            $error = "Correo o contraseña incorrectos";
        }

        mysqli_stmt_close($stmt);
    } else {
        $error = "Error en la consulta: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Veterinaria</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: #f2f6f9;
            font-family: Arial, sans-serif;
        }
        .centered-card {
            max-width: 350px;
            margin: 100px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        h2 {
            color: #333;
            margin-bottom: 20px;
        }
        .form input {
            width: 100%;
            padding: 10px;
            margin-bottom: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
        }
        .btn {
            background-color: #1e88e5;
            color: white;
            border: none;
            padding: 10px;
            width: 100%;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            transition: background-color 0.3s;
        }
        .btn:hover {
            background-color: #1565c0;
        }
        .error {
            color: red;
            font-size: 14px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="centered-card">
        <h2>Iniciar sesión</h2>
        <form method="POST" class="form">
            <input type="email" name="email" placeholder="Correo" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <input type="submit" value="Ingresar" class="btn">
        </form>
        <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    </div>
</body>
</html>

