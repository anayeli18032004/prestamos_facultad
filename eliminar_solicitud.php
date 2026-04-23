<?php
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");
$id = (int)$_GET['id'];
$conn->query("DELETE FROM solicitudes WHERE id = $id");
header("Location: listar_solicitudes.php");
?>