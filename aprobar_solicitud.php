<?php
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$id = 34; // ID de la solicitud a aprobar

$sql = "UPDATE solicitudes SET estado = 'aprobado', admin_aprobo = 'Admin', fecha_aprobacion = NOW() WHERE id = $id";

if ($conn->query($sql)) {
    echo "Solicitud $id aprobada.";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>