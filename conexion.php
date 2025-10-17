<?php
// Datos de conexión
$servidor = "localhost"; // Servidor local de XAMPP
$usuario = "root";       // Usuario por defecto de phpMyAdmin (sin contraseña)
$password = "";          // Contraseña por defecto (vacía)
$database = "sicor_db";  // El nombre de la BD que creaste

// Intentar la conexión a la base de datos
$conn = new mysqli($servidor, $usuario, $password, $database);

// Verificar la conexión
if ($conn->connect_error) {
    // Si hay un error, lo muestra y termina la ejecución
    die("Error de conexión a la base de datos: " . $conn->connect_error);
}

// Opcional: Establecer el juego de caracteres (útil para acentos y ñ)
$conn->set_charset("utf8mb4");

// Si la conexión es exitosa, el script simplemente continúa.
?>