<?php
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$result = $conn->query("SELECT id, nombre_completo, no_cuenta, fecha_solicitud, estado FROM solicitudes ORDER BY id DESC LIMIT 10");

echo "<table border='1'>";
echo "<tr><th>ID</th><th>Nombre</th><th>No. Cuenta</th><th>Fecha</th><th>Estado</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['nombre_completo'] . "</td>";
    echo "<td>" . $row['no_cuenta'] . "</td>";
    echo "<td>" . $row['fecha_solicitud'] . "</td>";
    echo "<td>" . $row['estado'] . "</td>";
    echo "</tr>";
}
echo "</table>";

$conn->close();
?>