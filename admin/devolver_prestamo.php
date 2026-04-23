<?php
session_start();
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

$id = (int)$_GET['id'];
$fecha_hoy = date('Y-m-d');
$hora_ahora = date('H:i');

$sql = "UPDATE solicitudes SET 
        estado = 'devuelto',
        fecha_devolucion = '$fecha_hoy',
        hora_devolucion = '$hora_ahora'
        WHERE id = $id";

if ($conn->query($sql)) {
    header("Location: mis_prestamos.php");
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>