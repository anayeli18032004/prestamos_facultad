<?php
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$result = $conn->query("SHOW TABLES");

echo "Tablas en la base de datos:<br>";
while ($row = $result->fetch_array()) {
    echo $row[0] . "<br>";
}

$conn->close();
?>