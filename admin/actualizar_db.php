<?php
session_start();
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

echo "<h1>🔧 Actualizando Base de Datos</h1>";

// Agregar columna rol
$sql = "ALTER TABLE administradores ADD COLUMN rol VARCHAR(50) DEFAULT 'usuario'";
if ($conn->query($sql)) {
    echo "<p style='color:green;'>✅ Columna 'rol' agregada</p>";
} else {
    echo "<p style='color:orange;'>⚠️ " . $conn->error . "</p>";
}

// Agregar columna email
$sql = "ALTER TABLE administradores ADD COLUMN email VARCHAR(100) AFTER nombre";
if ($conn->query($sql)) {
    echo "<p style='color:green;'>✅ Columna 'email' agregada</p>";
} else {
    echo "<p style='color:orange;'>⚠️ " . $conn->error . "</p>";
}

// Agregar columna activo
$sql = "ALTER TABLE administradores ADD COLUMN activo TINYINT DEFAULT 1";
if ($conn->query($sql)) {
    echo "<p style='color:green;'>✅ Columna 'activo' agregada</p>";
} else {
    echo "<p style='color:orange;'>⚠️ " . $conn->error . "</p>";
}

// Actualizar admin existente
$sql = "UPDATE administradores SET rol = 'admin' WHERE usuario = 'admin'";
$conn->query($sql);

echo "<hr>";
echo "<p>✅ Actualización completada</p>";
echo "<a href='index.php'>Volver al panel</a>";

$conn->close();
?>