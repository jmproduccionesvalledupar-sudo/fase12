<?php
error_reporting(E_ALL);
ini_set('display_errors',1);

$conn = new mysqli("localhost","root","","proyecto_sri");

if($conn->connect_error){
    die("Error de conexión: ".$conn->connect_error);
}

/* ACTUALIZAR ESTADO */
if(isset($_POST['actualizar_estado'])){
    $id = intval($_POST['id']);
    $estado = $conn->real_escape_string($_POST['estado']);

    $conn->query("UPDATE tickets SET estado='$estado' WHERE id=$id");
}

/* FILTRO POR FECHA */
$filtro_fecha = "";
$where = "";

if(isset($_GET['fecha']) && !empty($_GET['fecha'])){
    $filtro_fecha = $_GET['fecha'];
    $where = "WHERE DATE(fecha) = '$filtro_fecha'";
}

$result = $conn->query("SELECT * FROM tickets $where ORDER BY fecha DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Módulo - Seguimiento de Reportes</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:"Poppins", sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:
    linear-gradient(rgba(0, 0, 0, 0.31), rgba(0, 0, 0, 0.32)),
    url("fondo_admin_soporte_tecnico.jpg") no-repeat center center/cover;
}

.container{
    width:95%;
    max-width:1200px;
    padding:40px;
    border-radius:20px;
    backdrop-filter:blur(15px);
    background:rgba(255,255,255,0.08);
    box-shadow:0 8px 32px rgba(0,0,0,0.4);
    color:white;
    position:relative;
}

h1{
    text-align:center;
    margin-bottom:25px;
    font-weight:500;
}

.logout{
    position:absolute;
    top:18px;
    right:18px;
    background:rgba(255,255,255,0.1);
    padding:10px 15px;
    border-radius:12px;
    display:flex;
    align-items:center;
    gap:8px;
    cursor:pointer;
    transition:0.3s;
    font-size:14px;
}

.logout:hover{
    background:#ff4d4d;
    transform:scale(1.05);
}

/* FILTRO */
.filtro{
    margin-bottom:20px;
    display:flex;
    gap:10px;
}

input[type="date"]{
    padding:10px;
    border:none;
    border-radius:8px;
}

button{
    padding:10px 15px;
    border:none;
    border-radius:8px;
    background:#0f3d46;
    color:white;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#145b66;
}

/* TABLA */
table{
    width:100%;
    border-collapse:collapse;
    background:rgba(255,255,255,0.1);
}

th, td{
    padding:10px;
    text-align:center;
    border:1px solid rgba(255,255,255,0.2);
}

th{
    background:#145b66;
}

select{
    padding:5px;
    border-radius:6px;
}

select option{
    color:black;
}
</style>
</head>
<body>

<div class="container">

    <div class="logout" onclick="confirmarSalida()">
        <i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión
    </div>

    <h1>Seguimiento de Reportes</h1>

    <!-- FILTRO -->
    <form method="GET" class="filtro">
        <input type="date" name="fecha" value="<?php echo $filtro_fecha; ?>">
        <button type="submit"><i class="fa-solid fa-filter"></i> Filtrar</button>
        <a href="seguimiento_reporte.php">
            <button type="button">Limpiar</button>
        </a>
    </form>

    <!-- TABLA -->
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Tipo</th>
            <th>Descripción</th>
            <th>Fecha</th>
            <th>Estado</th>
        </tr>

        <?php while($row = $result->fetch_assoc()){ ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['nombre']; ?></td>
            <td><?php echo $row['tipo']; ?></td>
            <td><?php echo $row['descripcion']; ?></td>
            <td><?php echo $row['fecha']; ?></td>
            <td>
                <form method="POST">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <select name="estado" onchange="this.form.submit()">
                        <option <?php if($row['estado']=="Pendiente") echo "selected"; ?>>Pendiente</option>
                        <option <?php if($row['estado']=="Realizado") echo "selected"; ?>>Realizado</option>
                        <option <?php if($row['estado']=="Anulado") echo "selected"; ?>>Anulado</option>
                    </select>
                    <input type="hidden" name="actualizar_estado" value="1">
                </form>
            </td>
        </tr>
        <?php } ?>

    </table>

</div>

<script>
function confirmarSalida() {
    let confirmar = confirm("¿Desea salir del módulo seguimiento de reportes?");
    
    if (confirmar) {
        window.location.href = "panel_admin_soporte_tecnico.php";
    }
}
</script>

</body>
</html>