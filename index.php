<?php
require 'database.php';

$sql = "SELECT * FROM usuarios";
$stmt = $conn->query($sql);
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Usuarios</title>
    <link rel="stylesheet" href="Style.css">
</head>
<body>

    <nav class="navbar">
        <div class="container">
            <h1 class="logo">Mi CRUD</h1>
            <ul class="nav-links">
                <li><a href="index.php">Inicio</a></li>
                <li><a href="agregar.php">Agregar</a></li>
            </ul>
        </div>
    </nav>

    <main class="content">
        <h2>Lista de Usuarios</h2>
        <table border="1" cellpadding="10" cellspacing="0">
            <tr>
                <th>ID</th><th>Nombre</th><th>Correo</th><th>Teléfono</th>
            </tr>
            <?php foreach ($usuarios as $usuario): ?>
                <tr>
                    <td><?= $usuario['id'] ?></td>
                    <td><?= $usuario['nombre'] ?></td>
                    <td><?= $usuario['correo'] ?></td>
                    <td><?= $usuario['telefono'] ?></td>
                    <td>
                        <a href="actualizar.php?id=<?= $usuario['id'] ?>">Editar</a> |
                        <a href="eliminar.php?id=<?= $usuario['id'] ?>" onclick="return confirm('¿Eliminar registro?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </main>

</body>
</html>