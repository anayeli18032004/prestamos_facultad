<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $usuario = $_POST['no_cuenta'] ?? '';
    $pass = $_POST['password'] ?? '';

    $sql = "SELECT * FROM usuarios WHERE (no_cuenta = '$usuario' OR nombre = '$usuario') AND rol = 'usuario'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($pass, $user['password'])) {

            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['usuario_nombre'] = $user['nombre'];
            $_SESSION['usuario_cuenta'] = $user['no_cuenta'];

            header("Location: index.php");
            exit();

        } else {
            $error = "Usuario o contraseña incorrectos";
        }

    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Usuario</title>
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial;
        }

        body{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#0c6a18,#0c6a18);
        }

        .login-box{
            background:white;
            padding:30px;
            border-radius:12px;
            width:350px;
            text-align:center;
            box-shadow:0 10px 25px rgba(0,0,0,0.2);
        }

        .login-box h2{
            margin-bottom:20px;
        }

        .error{
            background:#ffe5e5;
            color:#c0392b;
            padding:10px;
            border-radius:6px;
            margin-bottom:15px;
            font-size:14px;
        }

        .input-group{
            margin-bottom:15px;
        }

        input{
            width:100%;
            padding:10px;
            border:1px solid #ccc;
            border-radius:6px;
            outline:none;
            transition:0.3s;
        }

        input:focus{
            border-color:#0c6a18;
        }

        button{
            width:100%;
            padding:10px;
            background:#0c6a18;
            color:white;
            border:none;
            border-radius:6px;
            cursor:pointer;
            font-size:16px;
            transition:0.3s;
        }

        button:hover{
            background:#0a5214;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Acceso Usuarios</h2>

    <?php if($error) echo "<div class='error'>$error</div>"; ?>

    <form method="POST">
        <div class="input-group">
            <input type="text" name="no_cuenta" placeholder="Usuario (nombre o número de cuenta)" required>
        </div>

        <div class="input-group">
            <input type="password" name="password" placeholder="Contraseña" required>
        </div>

        <button type="submit">Ingresar</button>
    </form>
</div>

</body>
</html>
