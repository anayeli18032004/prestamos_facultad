<?php
session_start();
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if ($conn->connect_error) die("Error de conexión");
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

$solicitud_id = (int)$_GET['id'];
$admin_nombre = $_SESSION['admin_nombre'];

// Verificar si ya está registrado
$check = $conn->query("SELECT * FROM prestamos_registrados WHERE solicitud_id = $solicitud_id");
if ($check->num_rows == 0) {
    $conn->query("INSERT INTO prestamos_registrados (solicitud_id, admin_entregador, estado) VALUES ($solicitud_id, '$admin_nombre', 'prestado')");
}
$conn->query("UPDATE solicitudes SET estado = 'aprobado' WHERE id = $solicitud_id");

header('Location: index.php');
exit();
?>