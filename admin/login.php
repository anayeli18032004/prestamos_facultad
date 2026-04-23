<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

$error = '';
$debug_info = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];
    
    $sql = "SELECT * FROM administradores WHERE usuario = '$usuario'";
    $result = $conn->query($sql);
    
    // INFO DE DEPURACIÓN
    $debug_info .= "Usuario ingresado: " . htmlspecialchars($usuario) . "<br>";
    $debug_info .= "SQL ejecutada: " . htmlspecialchars($sql) . "<br>";
    $debug_info .= "Número de filas encontradas: " . $result->num_rows . "<br>";
    
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $debug_info .= "Usuario en BD: " . htmlspecialchars($user['usuario']) . "<br>";
        $debug_info .= "Rol en BD: " . htmlspecialchars($user['rol']) . "<br>";
        $debug_info .= "Password hash: " . htmlspecialchars(substr($user['password'], 0, 30)) . "...<br>";
        $debug_info .= "password_verify resultado: " . (password_verify($password, $user['password']) ? "✅ CORRECTO" : "❌ INCORRECTO") . "<br>";
        
        if (password_verify($password, $user['password'])) {
            if ($user['rol'] == 'admin') {
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_nombre'] = $user['nombre'];
                $_SESSION['admin_rol'] = $user['rol'];
                header('Location: index.php');
                exit();
            } else {
                $error = '❌ No tienes permisos de administrador';
            }
        } else {
            $error = '❌ Contraseña incorrecta';
        }
    } else {
        $error = '❌ Usuario no encontrado';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login Administrador</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{
            font-family:'Segoe UI',sans-serif;
            background:linear-gradient(135deg,#0c6a18,#0c6a18);
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }
        .login-container{
            background:white;
            padding:40px;
            border-radius:20px;
            width:450px;
            box-shadow:0 20px 40px rgba(48, 153, 41, 0.2);
        }
        .login-container h2{
            color:#0c6a18;
            text-align:center;
            margin-bottom:10px;
        }
        .login-container p{
            color:#666;
            text-align:center;
            margin-bottom:30px;
        }
        .campo{margin-bottom:20px;}
        .campo label{
            display:block;
            margin-bottom:8px;
            font-weight:600;
        }
        .campo input{
            width:100%;
            padding:12px;
            border:1px solid #0c6a18;
            border-radius:10px;
            font-size:14px;
        }
        button{
            width:100%;
            padding:12px;
            background:#0c6a18;
            color:white;
            border:none;
            border-radius:10px;
            font-size:16px;
            font-weight:600;
            cursor:pointer;
        }
        button:hover{
            background:#0a5214;
        }
        .error{
            background:#f8d7da;
            color:#721c24;
            padding:10px;
            border-radius:8px;
            margin-bottom:20px;
            text-align:center;
        }
        .debug{
            background:#e8f4f8;
            color:#0c5460;
            padding:10px;
            border-radius:8px;
            margin-bottom:20px;
            font-size:12px;
            text-align:left;
            font-family:monospace;
        }
        .back-link{
            text-align:center;
            margin-top:20px;
        }
        .back-link a{
            color:#666;
            text-decoration:none;
        }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Panel Administrador</h2>
    <p>Ingresa tus credenciales</p>

    <?php if($debug_info): ?>
        <div class="debug">
            <strong>🔍 DEPURACIÓN:</strong><br>
            <?php echo $debug_info; ?>
        </div>
    <?php endif; ?>

    <?php if($error): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="campo">
            <label>Usuario</label>
            <input type="text" name="usuario" value="admin" required>
        </div>

        <div class="campo">
            <label>Contraseña</label>
            <input type="password" name="password" value="1234" required>
        </div>

        <button type="submit">Ingresar</button>
    </form>

    <div class="back-link">
        <a href="../index.php">← Volver al formulario</a>
    </div>
</div>

</body>
</html>