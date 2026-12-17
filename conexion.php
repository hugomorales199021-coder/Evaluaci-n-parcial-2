<?php
$host = 'localhost';
$db   = 'escuela_db';
$user = 'root'; // Cambiar según tu configuración
$pass = '';     // Cambiar según tu configuración

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>
