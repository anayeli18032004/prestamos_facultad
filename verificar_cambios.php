<?php
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

echo "<h2>VERIFICACIÓN: Todas las solicitudes (sin filtro)</h2>";
echo "<hr>";

// Simular login de cualquier usuario
echo "<h3>Ahora cualquier usuario que inicie sesión verá:</h3>";
echo "<br>";

$solicitudes = $conn->query("SELECT * FROM solicitudes WHERE eliminado != 1 ORDER BY id DESC");

if ($solicitudes->num_rows == 0) {
    echo "❌ No hay solicitudes";
} else {
    echo "✅ Total de solicitudes: " . $solicitudes->num_rows . "<br><br>";
    
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Nombre Solicitante</th><th>No. Cuenta</th><th>Aula</th><th>Estado</th><th>Fecha</th></tr>";
    while ($row = $solicitudes->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['nombre_completo']) . "</td>";
        echo "<td>" . $row['no_cuenta'] . "</td>";
        echo "<td>" . $row['aula'] . "</td>";
        echo "<td>" . $row['estado'] . "</td>";
        echo "<td>" . date('d/m/Y H:i', strtotime($row['fecha_solicitud'])) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

$conn->close();
?>