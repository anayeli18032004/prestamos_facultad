<?php
include 'config/database.php';

echo "<h1>🔧 Instalación del Sistema</h1>";
echo "<div style='max-width: 800px; margin: 0 auto; font-family: monospace;'>";

// Crear tabla solicitudes
$sql_solicitudes = "CREATE TABLE IF NOT EXISTS solicitudes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fecha_solicitud TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    nombre_completo VARCHAR(150) NOT NULL,
    no_cuenta VARCHAR(20) NOT NULL,
    aula VARCHAR(10) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    unidad_aprendizaje VARCHAR(100) NOT NULL,
    profesor VARCHAR(100) NOT NULL,
    hdmi INT DEFAULT 0,
    vga INT DEFAULT 0,
    control INT DEFAULT 0,
    extension INT DEFAULT 0,
    mimio INT DEFAULT 0,
    canon INT DEFAULT 0,
    bocinas INT DEFAULT 0,
    otro_equipo VARCHAR(200),
    otro_cantidad INT DEFAULT 0,
    estado ENUM('pendiente', 'aprobado') DEFAULT 'pendiente',
    fecha_prestamo DATE NULL,
    fecha_devolucion DATE NULL,
    observaciones TEXT NULL
)";

if ($conn->query($sql_solicitudes)) {
    echo "<p style='color: green;'>✅ Tabla 'solicitudes' creada correctamente</p>";
} else {
    echo "<p style='color: red;'>❌ Error: " . $conn->error . "</p>";
}

// Crear tabla administradores
$sql_admin = "CREATE TABLE IF NOT EXISTS administradores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    rol ENUM('admin', 'tecnico') DEFAULT 'tecnico',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql_admin)) {
    echo "<p style='color: green;'>✅ Tabla 'administradores' creada correctamente</p>";
    
    // Verificar si ya existe el admin
    $check = $conn->query("SELECT * FROM administradores WHERE usuario='admin'");
    if ($check->num_rows == 0) {
        $pass = password_hash('admin123', PASSWORD_DEFAULT);
        $insert = "INSERT INTO administradores (usuario, password, nombre, rol) 
                   VALUES ('admin', '$pass', 'Administrador', 'admin')";
        if ($conn->query($insert)) {
            echo "<p style='color: green;'>✅ Usuario admin creado (usuario: admin, contraseña: admin123)</p>";
        }
    } else {
        echo "<p style='color: blue;'>ℹ️ El usuario admin ya existe</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Error: " . $conn->error . "</p>";
}

echo "<hr>";
echo "<h2>✅ Instalación completada</h2>";
echo "<p>Ahora puedes usar el sistema:</p>";
echo "<ul>";
echo "<li><a href='index.php'>📝 Formulario de solicitud</a></li>";
echo "<li><a href='admin/login.php'>👑 Panel de administración</a> (admin / admin123)</li>";
echo "</ul>";

$conn->close();
echo "</div>";
?>