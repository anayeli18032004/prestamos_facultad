<?php
session_start();
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

if (!isset($_SESSION['usuario_id']) && !isset($_SESSION['admin_id'])) {
    header('Location: ../admin/login.php');
    exit();
}

// 🔥 Traer SOLO 2 solicitudes reales (la actual y la anterior)
$id = (int)$_GET['id'];
$result = $conn->query("SELECT * FROM solicitudes WHERE id <= $id ORDER BY id DESC LIMIT 2");

if ($result->num_rows == 0) {
    die("Solicitud no encontrada");
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Imprimir Solicitudes</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;}

body{
    font-family:'Segoe UI', Arial, sans-serif;
    background:#f0f2f5;
    padding:15px;
}

/* 🔥 CONTENEDOR VERTICAL */
.contenedor{
    display:flex;
    flex-direction:column;
    align-items:center;
    gap:15px;
}

/* 🔥 TU DISEÑO (compactado para que quepan 2) */
.papel{
    width:100%;
    max-width:750px;
    background:white;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    page-break-inside: avoid;
}

/* encabezado */
.encabezado{
    background:#1e3c72;
    color:white;
    padding:15px;
    text-align:center;
}

.encabezado h1{
    font-size:18px;
}

.folio{
    font-size:12px;
    margin-top:5px;
}

/* cuerpo */
.cuerpo{
    padding:15px;
}

.fila{
    display:flex;
    font-size:13px;
    margin-bottom:6px;
    border-bottom:1px solid #eee;
    padding-bottom:4px;
}

.etiqueta{
    width:150px;
    font-weight:bold;
    color:#1e3c72;
}

.valor{
    flex:1;
}

/* equipos */
.equipos-area{
    background:#e8f0fe;
    padding:10px;
    border-radius:10px;
    margin:10px 0;
    font-size:13px;
}

/* firmas */
.firmas{
    display:flex;
    margin-top:20px;
}

.firma{
    flex:1;
    text-align:center;
}

.linea{
    border-top:2px solid black;
    margin:30px 20px 5px 20px;
}

/* botones */
.botones{
    display:flex;
    justify-content:center;
    gap:10px;
    margin-top:15px;
}

button{
    background:#1e3c72;
    color:white;
    border:none;
    padding:10px 20px;
    border-radius:8px;
    cursor:pointer;
}

/* 🔥 IMPRESIÓN PERFECTA */
@media print{

    @page{
        size:A4;
        margin:10mm;
    }

    body{
        background:white;
        zoom:0.75; /* 🔥 clave para que quepan 2 */
    }

    .botones{
        display:none;
    }

    .contenedor{
        gap:10px;
    }
}
</style>
</head>

<body>

<div class="contenedor">

<?php while($row = $result->fetch_assoc()): ?>

<div class="papel">

    <div class="encabezado">
        <h1>SOLICITUD DE PRÉSTAMO</h1>
        <p>Facultad de Ciencias de la Conducta</p>
        <div class="folio">Folio: <?php echo str_pad($row['id'],6,'0',STR_PAD_LEFT); ?></div>
    </div>

    <div class="cuerpo">

        <div class="fila"><div class="etiqueta">Nombre:</div><div class="valor"><?php echo $row['nombre_completo']; ?></div></div>
        <div class="fila"><div class="etiqueta">Cuenta:</div><div class="valor"><?php echo $row['no_cuenta']; ?></div></div>
        <div class="fila"><div class="etiqueta">Teléfono:</div><div class="valor"><?php echo $row['telefono']; ?></div></div>
        <div class="fila"><div class="etiqueta">Profesor:</div><div class="valor"><?php echo $row['profesor']; ?></div></div>
        <div class="fila"><div class="etiqueta">Aula:</div><div class="valor"><?php echo $row['aula']; ?></div></div>
        <div class="fila"><div class="etiqueta">Materia:</div><div class="valor"><?php echo $row['unidad_aprendizaje']; ?></div></div>
        <div class="fila"><div class="etiqueta">Carrera:</div><div class="valor"><?php echo $row['carrera']; ?></div></div>
        <div class="fila"><div class="etiqueta">Fecha:</div><div class="valor"><?php echo date('d/m/Y H:i',strtotime($row['fecha_solicitud'])); ?></div></div>

       <div class="equipos-area">
    <strong>Equipos:</strong><br>

    <?php
    if(($row['hdmi'] || $row['cable_hdmi']) ){
        echo "HDMI: <strong>" . ($row['numero_hdmi'] ?: 'No asignado') . "</strong><br>";
    }

    if(($row['vga'] || $row['cable_vga']) ){
        echo "VGA: <strong>" . ($row['numero_vga'] ?: 'No asignado') . "</strong><br>";
    }

    if(($row['control'] || $row['control_canon']) ){
        echo "CONTROL: <strong>" . ($row['numero_control'] ?: 'No asignado') . "</strong><br>";
    }

    if(($row['mimio'] || $row['convertidor_mimio']) ){
        echo "MIMIO: <strong>" . ($row['numero_mimio'] ?: 'No asignado') . "</strong><br>";
    }

    if($row['bocinas']){
        echo "BOCINAS: <strong>" . ($row['numero_bocinas'] ?: 'No asignado') . "</strong><br>";
    }

    if($row['extension']){
        echo "EXTENSIÓN: <strong>" . ($row['numero_extension'] ?: 'No asignado') . "</strong><br>";
    }

    if($row['canon']){
        echo "CAÑÓN: <strong>" . ($row['numero_canon'] ?: 'No asignado') . "</strong><br>";
    }
    ?>
</div>

        <div class="fila">
            <div class="etiqueta">Estado:</div>
            <div class="valor"><?php echo strtoupper($row['estado']); ?></div>
        </div>

        <!-- 🔥 FIRMAS -->
        <div class="firmas">
            <div class="firma">
                <div class="linea"></div>
                Firma del Solicitante
            </div>
            <div class="firma">
                <div class="linea"></div>
                Firma del Responsable
            </div>
        </div>

    </div>

</div>

<?php endwhile; ?>

</div>

<div class="botones">
    <button onclick="window.print()">🖨️ Imprimir</button>
    <button onclick="window.close()">Cerrar</button>
</div>

</body>
</html>