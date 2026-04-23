<?php
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

$nombre = $conn->real_escape_string($_POST['nombre']);
$inicio = (int)$_POST['numero_inicio'];
$fin = (int)$_POST['numero_fin'];

$sql = "INSERT INTO insumos (nombre, numero_inicio, numero_fin) VALUES ('$nombre', $inicio, $fin)";
$conn->query($sql);

header("Location: gestion_insumos.php");
?>