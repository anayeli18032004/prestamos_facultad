<?php
$conn = new mysqli("localhost", "root", "", "prestamos_facultad");

$anio    = $_GET['anio'] ?? date('Y');
$periodo = $_GET['periodo'] ?? 'A';
$filtro  = $_GET['filtro'] ?? 'mes';

/* ===== SEMESTRES ===== */
if($periodo == 'A'){
    $inicio = "$anio-02-01";
    $fin    = "$anio-07-31";
}else{
    $inicio = "$anio-08-01";
    $fin    = ($anio+1)."-01-31";
}

/* ===== FILTROS REALES ===== */
if($filtro == 'dia'){
    $cond = "DATE(fecha_solicitud) = CURDATE()";
}elseif($filtro == 'mes'){
    $cond = "MONTH(fecha_solicitud)=MONTH(CURDATE()) AND YEAR(fecha_solicitud)=YEAR(CURDATE())";
}else{
    $cond = "YEAR(fecha_solicitud) = '$anio'";
}

/* ===== CONSULTA ===== */
$sql = "SELECT * FROM solicitudes 
        WHERE fecha_solicitud BETWEEN '$inicio' AND '$fin'
        AND $cond
        ORDER BY fecha_solicitud DESC";

$res = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Inventario</title>

<style>
body{
    font-family:Arial;
    background:#f0f2f5;
    margin:0;
    padding:20px;
}

/* ===== CONTENEDOR ===== */
.container{
    max-width:900px;
    margin:auto;
}

/* ===== BOTONES ===== */
.top{
    margin-bottom:15px;
}
select, button{
    padding:8px;
    border-radius:6px;
}
button{
    background:#1e3c72;
    color:#fff;
    border:none;
}

/* ===== FORMATO HOJA ===== */
@page{
    size:A4;
    margin:10mm;
}

.sheet{
    display:flex;
    flex-direction:column;
    justify-content:space-between;
    height:calc(297mm - 20mm);
    page-break-after:always;
}

/* ===== TARJETA (FORMATO EXACTO) ===== */
.card{
    background:#fff;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
    margin-bottom:10px;
    break-inside:avoid;
}

.header{
    background:#2f4a7d;
    color:white;
    text-align:center;
    padding:15px;
}

.body{
    padding:15px;
}

.body p{
    margin:6px 0;
}

.equipos{
    background:#e3e9f2;
    padding:10px;
    border-radius:8px;
    margin-top:10px;
}

.firmas{
    display:flex;
    justify-content:space-between;
    margin-top:25px;
}

.linea{
    width:40%;
    border-top:2px solid #333;
    text-align:center;
    padding-top:5px;
}

/* ocultar botones al imprimir */
@media print{
    .no-print{ display:none; }
}

.semestres{
    display:flex;
    gap:20px;
    margin-bottom:20px;
}

.btn-semestre{
    flex:1;
    text-decoration:none;
    background:#1e3c72;
    color:white;
    padding:25px;
    border-radius:12px;
    text-align:center;
    font-size:22px;
    font-weight:bold;
    transition:0.3s;
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

.btn-semestre span{
    display:block;
    font-size:14px;
    margin-top:5px;
    font-weight:normal;
}

.btn-semestre:hover{
    transform:scale(1.05);
}

.btn-semestre.activo{
    background:#28a745;
}
</style>
</head>

<body>

<div class="container">

<div class="top no-print">

<div class="semestres no-print">
    <a href="?periodo=A&filtro=<?php echo $filtro; ?>&anio=<?php echo $anio; ?>" 
       class="btn-semestre <?php echo ($periodo=='A')?'activo':''; ?>">
        📘 SEMESTRE A<br>
        <span>Febrero - Julio</span>
    </a>

    <a href="?periodo=B&filtro=<?php echo $filtro; ?>&anio=<?php echo $anio; ?>" 
       class="btn-semestre <?php echo ($periodo=='B')?'activo':''; ?>">
        📗 SEMESTRE B<br>
        <span>Agosto - Enero</span>
    </a>
</div>
<form method="GET">


    <select name="filtro">
        <option value="dia" <?= $filtro=='dia'?'selected':'' ?>>Día</option>
        <option value="mes" <?= $filtro=='mes'?'selected':'' ?>>Mes</option>
        <option value="anio" <?= $filtro=='anio'?'selected':'' ?>>Año</option>
    </select>

    <button>Filtrar</button>
    <button type="button" onclick="window.print()">🖨 Imprimir TODAS</button>
</form>
</div>

<?php
$i = 0;

if($res && $res->num_rows > 0){
while($row = $res->fetch_assoc()){

    if($i % 2 == 0){
        echo "<div class='sheet'>";
    }
?>

<div class="card">
    <div class="header">
        <h3>SOLICITUD DE PRÉSTAMO</h3>
        Facultad de Ciencias de la Conducta<br>
        Folio: <?php echo $row['id']; ?>
    </div>

    <div class="body">
        <p><b>Nombre:</b> <?php echo $row['nombre_completo']; ?></p>
        <p><b>Cuenta:</b> <?php echo $row['no_cuenta']; ?></p>
        <p><b>Teléfono:</b> <?php echo $row['telefono']; ?></p>
        <p><b>Profesor:</b> <?php echo $row['profesor']; ?></p>
        <p><b>Aula:</b> <?php echo $row['aula']; ?></p>
        <p><b>Materia:</b> <?php echo $row['unidad_aprendizaje']; ?></p>
        <p><b>Carrera:</b> <?php echo $row['carrera']; ?></p>
        <p><b>Fecha:</b> <?php echo $row['fecha_solicitud']; ?></p>

        <div class="equipos">
            <b>Equipos:</b><br>
            <?php
            if($row['hdmi']) echo "HDMI: ".$row['numero_hdmi']."<br>";
            if($row['vga']) echo "VGA: ".$row['numero_vga']."<br>";
            if($row['control']) echo "CONTROL: ".$row['numero_control']."<br>";
            if($row['extension']) echo "EXTENSIÓN: ".$row['numero_extension']."<br>";
            ?>
        </div>

        <p><b>Estado:</b> <?php echo strtoupper($row['estado']); ?></p>


    </div>
</div>

<?php
$i++;

if($i % 2 == 0){
    echo "</div>";
}
}

if($i % 2 != 0){
    echo "</div>";
}

}else{
    echo "<p>No hay resultados</p>";
}
?>

</div>

</body>
</html>