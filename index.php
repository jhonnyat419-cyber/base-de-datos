<?php
session_start();
if (!isset($_SESSION["email"])) {
    header("Location: login.php");
    exit();
}

include("connection.php");
$con = connection();

$sql = "SELECT * FROM administradores ORDER BY primer_nombre ASC";
$query = mysqli_query($con, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administradores - Veterinaria</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topbar">
        <h1>Panel - Administradores</h1>
        <div>
            <span class="small">Usuario: <?= htmlspecialchars($_SESSION['email']) ?></span>
            <a href="logout.php" class="btn btn-ghost">Cerrar sesión</a>
        </div>
    </header>

    <main class="container">
        <section class="card">
            <h2>Crear Administrador</h2>
            <form action="insert_user.php" method="POST" class="form-grid">
                <input type="text" name="primer_nombre" placeholder="Primer nombre" required>
                <input type="text" name="segundo_nombre" placeholder="Segundo nombre">
                <input type="text" name="primer_apellido" placeholder="Primer apellido" required>
                <input type="text" name="segundo_apellido" placeholder="Segundo apellido">
                <input type="text" name="cedula" placeholder="Cédula" required>
                <input type="email" name="email" placeholder="Correo" required>
                <input type="text" name="password" placeholder="Contraseña" required>
                <input type="submit" value="Agregar" class="btn">
            </form>
        </section>

        <section class="card">
            <h2>Lista de Administradores</h2>
            <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Primer nombre</th>
                        <th>Segundo nombre</th>
                        <th>Primer apellido</th>
                        <th>Segundo apellido</th>
                        <th>Cédula</th>
                        <th>Email</th>
                        <th>Contraseña</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_array($query)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row["primer_nombre"]) ?></td>
                        <td><?= htmlspecialchars($row["segundo_nombre"]) ?></td>
                        <td><?= htmlspecialchars($row["primer_apellido"]) ?></td>
                        <td><?= htmlspecialchars($row["segundo_apellido"]) ?></td>
                        <td><?= htmlspecialchars($row["cedula"]) ?></td>
                        <td><?= htmlspecialchars($row["email"]) ?></td>
                        <td><?= htmlspecialchars($row["password"]) ?></td>
                        <td>
                            <a class="link" href="update.php?cedula=<?= urlencode($row['cedula']) ?>">Editar</a> |
                            <a class="link" href="delete_user.php?cedula=<?= urlencode($row['cedula']) ?>" onclick="return confirm('¿Eliminar este administrador?')">Eliminar</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            </div>
        </section>
    </main>
</body>
</html>
