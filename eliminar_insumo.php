<?php
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");
$id = (int)$_GET['id'];
$conn->query("DELETE FROM insumos WHERE id = $id");
header("Location: gestion_insumos.php");
?>