<?php
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

echo "<h2>Verificación de estados en solicitudes</h2>";
echo "<hr>";

// Ver los últimos 5 registros
$solicitudes = $conn->query("SELECT id, nombre_completo, estado FROM solicitudes ORDER BY id DESC LIMIT 5");

echo "<table border='1'>";
echo "<tr><th>ID</th><th>Nombre</th><th>Estado</th></tr>";
while ($row = $solicitudes->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['nombre_completo'] . "</td>";
    echo "<td>" . $row['estado'] . "</td>";
    echo "</tr>";
}
echo "</table>";

echo "<hr>";
echo "<h3>Estados disponibles ahora:</h3>";
echo "- pendiente<br>";
echo "- aprobado<br>";
echo "- <strong style='color: green;'>entregado</strong> (nuevo)<br>";
echo "- <strong style='color: green;'>aceptado</strong> (nuevo)<br>";
echo "- entregado<br>";

$conn->close();
?>