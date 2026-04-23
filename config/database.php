<?php
// Configuración de la base de datos
$host = 'localhost';        // Servidor (normalmente localhost)
$user = 'root';             // Usuario de MySQL (en XAMPP es 'root')
$pass = '';                 // Contraseña (en XAMPP está vacía)
$dbname = 'prestamos_facultad';  // Nombre de tu base de datos

// Crear la conexión
$conn = new mysqli($host, $user, $pass, $dbname);

// Verificar si hay error
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Configurar caracteres (para que funcionen las letras con acento)
$conn->set_charset("utf8mb4");

// Función para iniciar sesión (para el panel admin)
session_start();
?>