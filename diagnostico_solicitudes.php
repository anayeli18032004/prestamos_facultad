<?php
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

echo "<h2>DIAGNÓSTICO: Solicitudes por Usuario</h2>";
echo "<hr>";

// Ver todos los usuarios
$usuarios = $conn->query("SELECT id, nombre, no_cuenta, rol FROM usuarios WHERE rol = 'usuario' ORDER BY id DESC LIMIT 5");

while ($user = $usuarios->fetch_assoc()) {
    echo "<h3>Usuario: " . htmlspecialchars($user['nombre']) . "</h3>";
    echo "No. Cuenta: " . htmlspecialchars($user['no_cuenta']) . "<br>";
    
    // Solicitudes con ese no_cuenta
    $solicitudes = $conn->query("SELECT id, nombre_completo, no_cuenta, estado, eliminado FROM solicitudes WHERE no_cuenta = '{$user['no_cuenta']}'");
    
    echo "Total solicitudes: " . $solicitudes->num_rows . "<br>";
    
    if ($solicitudes->num_rows > 0) {
        echo "<table border='1'>";
        echo "<tr><th>ID</th><th>Nombre</th><th>No. Cuenta</th><th>Estado</th><th>Eliminado</th></tr>";
        while ($sol = $solicitudes->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $sol['id'] . "</td>";
            echo "<td>" . $sol['nombre_completo'] . "</td>";
            echo "<td>" . $sol['no_cuenta'] . "</td>";
            echo "<td>" . $sol['estado'] . "</td>";
            echo "<td>" . ($sol['eliminado'] ?? 0) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color: red;'>⚠️ No hay solicitudes para este usuario</p>";
    }
    echo "<hr>";
}

$conn->close();
?>