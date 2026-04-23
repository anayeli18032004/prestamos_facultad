<?php
session_start();
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// 🔥 INSERTAR USUARIO
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nombre = $_POST['nombre'];
    $cuenta = $_POST['no_cuenta'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $conn->query("INSERT INTO usuarios (nombre, no_cuenta, password, rol) 
                  VALUES ('$nombre', '$cuenta', '$password', 'usuario')");

    header("Location: usuarios.php");
    exit();
}

$usuarios = $conn->query("SELECT * FROM usuarios ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Usuarios</title>
    <style>
        body{
            font-family:Arial;
            background: linear-gradient(135deg,#0c6a18,#0c6a18);
            padding:20px;
        }

        .card{
            background:white;
            border-radius:15px;
            padding:25px;
            box-shadow:0 10px 30px rgba(0,0,0,0.2);
        }

        h2{
            color:#0c6a18;
        }

        form{
            margin-bottom:20px;
        }

        input{
            padding:10px;
            margin-right:10px;
            border:1px solid #ccc;
            border-radius:8px;
        }

        button{
            padding:10px 15px;
            background:#0c6a18;
            color:white;
            border:none;
            border-radius:8px;
            cursor:pointer;
        }

        button:hover{
            background:#094d12;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th{
            background:#0c6a18;
            color:white;
            padding:12px;
            text-align:left;
        }

        td{
            padding:10px;
            border-bottom:1px solid #ddd;
        }

        tr:hover{
            background:#f3f9f4;
        }

        .btn-ver{
            background:#0c6a18;
            color:white;
            padding:6px 12px;
            text-decoration:none;
            border-radius:6px;
        }

        .btn-ver:hover{
            background:#094d12;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>👥 Usuarios</h2>

    <!-- 🔥 FORMULARIO -->
   <form method="POST" autocomplete="off">
    <input type="text" name="nombre" placeholder="Nombre" required value="">
    <input type="text" name="no_cuenta" placeholder="Cuenta" required value="">
    <input type="password" name="password" placeholder="Contraseña" required value="">
    <button type="submit">➕ Agregar Usuario</button>
</form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Cuenta</th>
                <th>Contraseña</th>
                <th>Último Login</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $usuarios->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['nombre']; ?></td>
                <td><?php echo $row['no_cuenta']; ?></td>
                <td>********</td>
                <td><?php echo $row['ultimo_login'] ? date('d/m/Y H:i', strtotime($row['ultimo_login'])) : 'Nunca'; ?></td>
                <td>
                    <a href="ver_usuario.php?id=<?php echo $row['id']; ?>" class="btn-ver">
                        Ver detalles
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>