<?php
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$cuenta = '101010'; // Cambia esto al no_cuenta del usuario

$solicitudes = $conn->query("SELECT * FROM solicitudes WHERE no_cuenta = '$cuenta' ORDER BY id DESC");

echo "Solicitudes para no_cuenta $cuenta (incluyendo eliminadas):<br>";
if ($solicitudes->num_rows == 0) {
    echo "No hay solicitudes.";
} else {
    while ($row = $solicitudes->fetch_assoc()) {
        echo "ID: " . $row['id'] . " - Estado: " . $row['estado'] . " - Eliminado: " . ($row['eliminado'] ?? 0) . "<br>";
    }
}

$conn->close();
?>