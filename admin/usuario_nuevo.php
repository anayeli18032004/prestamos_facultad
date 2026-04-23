<?php
session_start();
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nombre = $_POST['nombre'];
    $cuenta = $_POST['no_cuenta']; // OJO: name del input sin espacios
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $rol = $_POST['rol'];

    // IMPORTANTE: El campo es 'no_cuenta' en la tabla usuarios
    $conn->query("INSERT INTO usuarios (nombre, no_cuenta, password, rol) 
                  VALUES ('$nombre', '$cuenta', '$password', '$rol')");

    header('Location: usuarios.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Nuevo Usuario</title>
    <style>
        body{font-family:Arial;background:#f0f2f5;padding:20px;}
        .card{background:white;border-radius:10px;padding:20px;max-width:500px;margin:0 auto;}
        input,select{width:100%;padding:10px;margin:10px 0;border:1px solid #ddd;border-radius:5px;}
        button{background:#28a745;color:white;padding:10px;border:none;border-radius:5px;cursor:pointer;width:100%;}
    </style>
</head>
<body>
    <div class="card">
        <h2>Nuevo Usuario</h2>
        <form method="POST">
            <input type="text" name="nombre" placeholder="Nombre completo" required>
            <input type="text" name="no_cuenta" placeholder="Número de cuenta" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <select name="rol">
                <option value="usuario">Usuario (Alumno)</option>
            </select>
            <button type="submit">Guardar</button>
        </form>
        <a href="index.php">← Volver</a>
    </div>
</body>
</html>
