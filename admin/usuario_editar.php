<?php
session_start();
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Verificar sesión
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

$id = (int)$_GET['id'];
$usuario = $conn->query("SELECT * FROM administradores WHERE id = $id")->fetch_assoc();

if (!$usuario) {
    header('Location: usuarios.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $email = $conn->real_escape_string($_POST['email']);
    $rol = $conn->real_escape_string($_POST['rol']);
    $activo = isset($_POST['activo']) ? 1 : 0;
    
    $sql = "UPDATE administradores SET 
            nombre='$nombre', 
            email='$email', 
            rol='$rol', 
            activo=$activo";
    
    // Si se cambió la contraseña
    if (!empty($_POST['password'])) {
        $password = $_POST['password'];
        $pass_hash = password_hash($password, PASSWORD_DEFAULT);
        $sql .= ", password='$pass_hash'";
    }
    
    $sql .= " WHERE id=$id";
    
    if ($conn->query($sql)) {
        $success = "✅ Usuario actualizado correctamente";
        // Recargar datos
        $usuario = $conn->query("SELECT * FROM administradores WHERE id = $id")->fetch_assoc();
    } else {
        $error = "❌ Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #e0e0e0; font-family: Arial, sans-serif; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .header { background: #1e3c72; color: white; padding: 20px; }
        .header h1 { font-size: 22px; }
        .content { padding: 30px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 8px; color: #333; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 14px; }
        .checkbox-group { display: flex; align-items: center; gap: 10px; }
        .checkbox-group input { width: auto; }
        .btn { background: #28a745; color: white; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        .btn:hover { background: #218838; }
        .btn-cancelar { background: #6c757d; text-decoration: none; display: inline-block; margin-left: 10px; }
        .btn-cancelar:hover { background: #5a6268; }
        .error { background: #f8d7da; color: #721c24; padding: 12px; border-radius: 5px; margin-bottom: 20px; }
        .success { background: #d4edda; color: #155724; padding: 12px; border-radius: 5px; margin-bottom: 20px; }
        .footer { padding: 20px; text-align: center; border-top: 1px solid #ddd; background: #f8f9fa; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>✏️ Editar Usuario: <?php echo htmlspecialchars($usuario['usuario']); ?></h1>
    </div>
    
    <div class="content">
        <?php if($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Usuario</label>
                <input type="text" value="<?php echo htmlspecialchars($usuario['usuario']); ?>" disabled>
                <small style="color:#666;">El nombre de usuario no se puede cambiar</small>
            </div>
            
            <div class="form-group">
                <label>Nombre Completo *</label>
                <input type="text" name="nombre" value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($usuario['email']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Nueva Contraseña (dejar en blanco para no cambiar)</label>
                <input type="password" name="password" placeholder="Nueva contraseña">
            </div>
            
            <div class="form-group">
                <label>Rol *</label>
                <select name="rol">
                    <option value="usuario" <?php echo $usuario['rol'] == 'usuario' ? 'selected' : ''; ?>>👤 Usuario (solo ver)</option>
                    <option value="tecnico" <?php echo $usuario['rol'] == 'tecnico' ? 'selected' : ''; ?>>🔧 Técnico (puede editar)</option>
                    <option value="admin" <?php echo $usuario['rol'] == 'admin' ? 'selected' : ''; ?>>👑 Administrador (todo)</option>
                </select>
            </div>
            
            <div class="form-group checkbox-group">
                <input type="checkbox" name="activo" id="activo" <?php echo $usuario['activo'] == 1 ? 'checked' : ''; ?>>
                <label for="activo">Usuario Activo</label>
            </div>
            
            <div style="margin-top: 25px;">
                <button type="submit" class="btn">💾 Guardar Cambios</button>
                <a href="usuarios.php" class="btn btn-cancelar">Cancelar</a>
            </div>
        </form>
    </div>
    
    <div class="footer">
        <small>Sistema de Préstamo de Equipos - Facultad de Ciencias</small>
    </div>
</div>
</body>
</html>
<?php $conn->close(); ?>