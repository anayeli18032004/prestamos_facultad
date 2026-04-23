<?php
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Simular que Jorge se logueó
$cuenta = '101010';

// Mostrar qué debería salir
echo "<h2>Simulación: Usuario con no_cuenta '$cuenta'</h2>";
echo "<hr>";

$result = $conn->query("SELECT * FROM usuarios WHERE no_cuenta = '$cuenta'");

if ($result->num_rows == 0) {
    echo "❌ Usuario no encontrado";
} else {
    $usuario = $result->fetch_assoc();
    echo "✅ Usuario encontrado:<br>";
    echo "- Nombre: " . htmlspecialchars($usuario['nombre']) . "<br>";
    echo "- No. Cuenta: " . htmlspecialchars($usuario['no_cuenta']) . "<br>";
    echo "- Rol: " . $usuario['rol'] . "<br>";
    echo "<hr>";
    
    // Ahora simular la consulta de usuario/index.php
    echo "<h3>Solicitudes que debería ver:</h3>";
    
    $solicitudes = $conn->query("SELECT * FROM solicitudes WHERE no_cuenta = '$cuenta' AND eliminado != 1 ORDER BY id DESC");
    
    echo "Resultado de la consulta:<br>";
    echo "SELECT * FROM solicitudes WHERE no_cuenta = '$cuenta' AND eliminado != 1 ORDER BY id DESC<br>";
    echo "Filas encontradas: " . $solicitudes->num_rows . "<br><br>";
    
    if ($solicitudes->num_rows == 0) {
        echo "❌ No hay solicitudes para este usuario";
    } else {
        echo "<table border='1'>";
        echo "<tr><th>ID</th><th>Nombre</th><th>Aula</th><th>Equipo</th><th>Estado</th><th>Fecha</th></tr>";
        while ($row = $solicitudes->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['nombre_completo'] . "</td>";
            echo "<td>" . $row['aula'] . "</td>";
            $equipos = [];
            if($row['hdmi']) $equipos[]="HDMI";
            if($row['vga']) $equipos[]="VGA";
            echo "<td>" . implode(", ", $equipos) . "</td>";
            echo "<td>" . $row['estado'] . "</td>";
            echo "<td>" . date('d/m/Y', strtotime($row['fecha_solicitud'])) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
}

$conn->close();
?>