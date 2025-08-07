<?php
require 'database.php';

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $telefono = $_POST['telefono'];

    $stmt = $conn->prepare("UPDATE usuarios SET nombre = ?, correo = ?, telefono = ? WHERE id = ?");
    $stmt->execute([$nombre, $correo, $telefono, $id]);

    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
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
        <h2>Editar Usuario</h2>
        <form method="POST" class="formulario">
            <label>Nombre:</label>
            <input type="text" name="nombre" value="<?= $usuario['nombre'] ?>" required>

            <label>Correo:</label>
            <input type="email" name="correo" value="<?= $usuario['correo'] ?>" required>

            <label>Teléfono:</label>
            <input type="text" name="telefono" value="<?= $usuario['telefono'] ?>">

            <button type="submit" class="btn">Actualizar</button>
        </form>
    </main>

</body>
</html>
