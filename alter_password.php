<?php
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$sql = "ALTER TABLE administradores MODIFY COLUMN password VARCHAR(255) NOT NULL";

if ($conn->query($sql)) {
    echo "✅ Campo password alterado a VARCHAR(255)";
} else {
    echo "❌ Error: " . $conn->error;
}

$conn->close();
?>