<?php
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$nueva_password = 'admin123';
$pass_hash = password_hash($nueva_password, PASSWORD_DEFAULT);

$sql = "UPDATE administradores SET password = '$pass_hash' WHERE usuario = 'admin'";

if ($conn->query($sql)) {
    echo "✅ Contraseña del admin actualizada a 'admin123'";
} else {
    echo "❌ Error: " . $conn->error;
}

$conn->close();
?>