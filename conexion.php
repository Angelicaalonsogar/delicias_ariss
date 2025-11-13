<?php
$host = "localhost";
$db   = "mi_sitio";
$user = "root";      // Usuario por defecto de XAMPP
$pass = "";          // Sin contraseña por defecto

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>
