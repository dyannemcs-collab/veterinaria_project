<?php
// db/conexion.php 

$host = 'localhost';
$db   = 'veterinaria_db'; 
$user = 'root';

// Contraseña vacía ('') por defecto en Laragon.
$pass = ''; 

$charset = 'utf8mb4';

// La cadena DSN (Data Source Name)
$dsn = "mysql:host=$host;dbname=$db;charset=$charset"; 

$options = [
    // Reportar errores como excepciones (fácil de manejar)
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    // Devuelve resultados como array asociativo (fácil de usar)
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     // Intenta establecer la conexión
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     // Si falla, detiene la aplicación y muestra un error
     exit("ERROR DE CONEXIÓN A LA BASE DE DATOS: " . $e->getMessage());
}
// El objeto $pdo ahora contiene la conexión a tu base de datos y se usa en los scripts de acción.
?>