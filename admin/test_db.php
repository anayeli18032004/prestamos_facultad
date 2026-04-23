<?php
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

echo "<h1>Diagnóstico Admin</h1>";

// Verificar tabla
$result = $conn->query("SHOW TABLES LIKE 'administradores'");
if($result->num_rows == 0) {
    echo "<p style='color:red'>❌ La tabla 'administradores' NO existe. Ejecuta el SQL.</p>";
} else {
    echo "<p style='color:green'>✅ La tabla 'administradores' existe.</p>";
    
    // Ver datos
    $admins = $conn->query("SELECT * FROM administradores");
    if($admins->num_rows == 0) {
        echo "<p style='color:red'>❌ No hay administradores registrados.</p>";
    } else {
        echo "<h2>Administradores:</h2>";
        while($row = $admins->fetch_assoc()) {
            echo "Usuario: " . $row['usuario'] . " - Contraseña: " . $row['password'] . "<br>";
        }
    }
}
?>