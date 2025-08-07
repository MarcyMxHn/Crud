<?php
$host = 'localhost';
$db = 'crud';
$user = 'root';
$pass = '';  // Solo si tienes contraseña le pones aquí

try {
    $conn = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo 'Error de conexión: ' . $e->getMessage();
    exit;
}
?>