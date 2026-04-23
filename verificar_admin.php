<?php
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$result = $conn->query("SELECT usuario, password, rol FROM administradores WHERE usuario='admin'");
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo "Usuario: " . $row['usuario'] . "<br>";
    echo "Hash: " . $row['password'] . "<br>";
    echo "Rol: " . $row['rol'] . "<br>";
    
    $password = 'admin123';
    if (password_verify($password, $row['password'])) {
        echo "✅ Verificación correcta";
    } else {
        echo "❌ Verificación fallida";
    }
} else {
    echo "Usuario admin no encontrado";
}

$conn->close();
?>