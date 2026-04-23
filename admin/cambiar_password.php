<?php
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nueva_password = $_POST['password'];
    $confirmar = $_POST['confirmar'];
    
    if ($nueva_password == $confirmar) {
        $pass_hash = password_hash($nueva_password, PASSWORD_DEFAULT);
        $sql = "UPDATE administradores SET password = '$pass_hash' WHERE usuario = 'admin'";
        
        if ($conn->query($sql)) {
            $mensaje = '<div style="color: green; background: #d4edda; padding: 10px; border-radius: 5px;">✅ Contraseña actualizada correctamente. Nueva contraseña: ' . htmlspecialchars($nueva_password) . '</div>';
        } else {
            $mensaje = '<div style="color: red; background: #f8d7da; padding: 10px; border-radius: 5px;">❌ Error: ' . $conn->error . '</div>';
        }
    } else {
        $mensaje = '<div style="color: red; background: #f8d7da; padding: 10px; border-radius: 5px;">❌ Las contraseñas no coinciden</div>';
    }
}

// Ver usuarios existentes
$result = $conn->query("SELECT id, usuario, nombre FROM administradores");
$usuarios = "";
while($row = $result->fetch_assoc()) {
    $usuarios .= "<li><strong>{$row['usuario']}</strong> - {$row['nombre']}</li>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cambiar Contraseña Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #e0e0e0; font-family: Arial, sans-serif; padding: 40px; }
        .container { max-width: 500px; margin: 0 auto; background: white; border-radius: 10px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        h1 { color: #1e3c72; margin-bottom: 20px; text-align: center; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: bold; margin-bottom: 8px; }
        input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 14px; }
        button { background: #28a745; color: white; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; }
        button:hover { background: #218838; }
        .info { background: #f8f9fa; padding: 15px; border-radius: 5px; margin-top: 20px; }
        .info ul { margin-left: 20px; margin-top: 10px; }
        hr { margin: 20px 0; }
        .btn-volver { display: block; text-align: center; margin-top: 15px; color: #1e3c72; text-decoration: none; }
    </style>
</head>
<body>
<div class="container">
    <h1>🔐 Cambiar Contraseña</h1>
    
    <?php echo $mensaje; ?>
    
    <form method="POST">
        <div class="form-group">
            <label>Nueva Contraseña</label>
            <input type="password" name="password" required>
        </div>
        
        <div class="form-group">
            <label>Confirmar Contraseña</label>
            <input type="password" name="confirmar" required>
        </div>
        
        <button type="submit">💾 Actualizar Contraseña</button>
    </form>
    
    <hr>
    
    <div class="info">
        <strong>📋 Usuarios registrados:</strong>
        <ul><?php echo $usuarios; ?></ul>
        <small>Si no ves el usuario 'admin', ejecuta el instalador.</small>
    </div>
    
    <a href="login.php" class="btn-volver">← Volver al login</a>
</div>
</body>
</html>
<?php $conn->close(); ?>