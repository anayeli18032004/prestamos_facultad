<?php
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$result = $conn->query("SELECT id, nombre, no_cuenta, rol FROM usuarios");

echo "<table border='1'>";
echo "<tr><th>ID</th><th>Nombre</th><th>No. Cuenta</th><th>Rol</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['nombre'] . "</td>";
    echo "<td>" . $row['no_cuenta'] . "</td>";
    echo "<td>" . $row['rol'] . "</td>";
    echo "</tr>";
}
echo "</table>";

$conn->close();
?>