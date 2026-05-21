<?php
// C:\xampp\htdocs\liga\conexion.php
$host = 'localhost';
$db   = 'ligabetplay_db';
$user = 'root'; // Usuario por defecto de XAMPP
$pass = '';     // Contraseña vacía por defecto en XAMPP
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     die("Error crítico de conexión en el servidor: " . $e->getMessage());
}
?>