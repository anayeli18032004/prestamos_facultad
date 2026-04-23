<?php
$conn = new mysqli("localhost", "root", "");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Crear base de datos
$conn->query("CREATE DATABASE IF NOT EXISTS prestamos_facultad");
$conn->select_db("prestamos_facultad");

// Crear tabla de solicitudes
$sql = "CREATE TABLE IF NOT EXISTS solicitudes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fecha_solicitud TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    nombre_completo VARCHAR(150) NOT NULL,
    no_cuenta VARCHAR(20) NOT NULL,
    aula VARCHAR(10),
    telefono VARCHAR(20) NOT NULL,
    unidad_aprendizaje VARCHAR(100) NOT NULL,
    profesor VARCHAR(100) NOT NULL,
    carrera VARCHAR(100),
    hdmi INT DEFAULT 0,
    vga INT DEFAULT 0,
    control INT DEFAULT 0,
    extension INT DEFAULT 0,
    mimio INT DEFAULT 0,
    canon INT DEFAULT 0,
    bocinas INT DEFAULT 0,
    otro_equipo VARCHAR(200),
    otro_cantidad INT DEFAULT 0,
    estado VARCHAR(20) DEFAULT 'pendiente'
)";

if ($conn->query($sql)) {
    echo "✅ Tabla solicitudes creada<br>";
} else {
    echo "❌ Error: " . $conn->error . "<br>";
}

// Crear tabla administradores
$conn->query("CREATE TABLE IF NOT EXISTS administradores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nombre VARCHAR(100) NOT NULL
)");

// Crear admin
$check = $conn->query("SELECT * FROM administradores WHERE usuario='admin'");
if ($check->num_rows == 0) {
    $pass = password_hash('admin123', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO administradores (usuario, password, nombre) VALUES ('admin', '$pass', 'Administrador')");
    echo "✅ Usuario admin creado (admin / admin123)<br>";
}

echo "<hr>";
echo "<h2>✅ Instalación completada</h2>";
echo "<a href='index.php'>Ir al formulario</a> | ";
echo "<a href='listar_solicitudes.php'>Ver solicitudes</a>";

$conn->close();
?>