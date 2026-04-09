<?php
include("conexion_crear_pdv.php");

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("PDV no válido.");
}

$id_pdv = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM info_pdv WHERE id = ?");
$stmt->bind_param("i", $id_pdv);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows == 0) {
    die("PDV no encontrado.");
}

$pdv = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Módulo PDV</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: "Poppins", sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:url("fondo_detalle_pdv.jpg") no-repeat center/cover;
}

.container{
    width:950px;
    padding:40px;
    border-radius:20px;
    background: rgba(71, 68, 68, 0.55);
    backdrop-filter: blur(15px);
    text-align:center;
    color:white;
    position:relative;
}

h2{
    font-size:28px;
    margin-bottom:15px;
}

/* INFORMACIÓN PDV */
.info-pdv{
    margin-bottom:30px;
    font-size:13px;
    opacity:0.85;
    line-height:1.6;
}

/* BOTONES */
.botones{
    display:flex;
    justify-content:center;
    gap:20px;
    flex-wrap:wrap;
}

.modulo-btn{
    width:250px;
    padding:15px;
    border:none;
    border-radius:15px;
    background:#0f4c4f;
    color:white;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
    text-decoration:none;
    box-shadow:0 5px 15px rgba(0,0,0,0.3);
    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
}

.modulo-btn:hover{
    transform:translateY(-5px);
    background:#176d70;
}

/* BOTÓN CERRAR SESIÓN CON EFECTO */
.logout{
    position:absolute;
    top:20px;
    right:20px;
    background:rgba(255,255,255,0.1);
    padding:12px 18px;
    border-radius:12px;
    cursor:pointer;
    transition:0.3s;
    font-size:14px;
    display:flex;
    align-items:center;
    gap:8px;
    border:none;
    color:white;
}

.logout:hover{
    background:#ff4d4d;
    transform:scale(1.05);
}
</style>
</head>

<body>

<div class="container">

<!-- BOTÓN CERRAR SESIÓN CON EFECTO -->
<button class="logout" onclick="confirmarSalida()">
    <i class="fa-solid fa-right-from-bracket"></i>
    Cerrar Sesión
</button>

<h2><?php echo $pdv['nombre']; ?></h2>

<div class="info-pdv">
    ID: <?php echo $pdv['id']; ?> |
    Dirección: <?php echo $pdv['direccion']; ?> |
    Teléfono: <?php echo $pdv['telefono']; ?> |
    Correo: <?php echo $pdv['correo']; ?>
</div>

<div class="botones">

    <a class="modulo-btn" href="stock_pdv.php?id=<?php echo $id_pdv; ?>">
        <i class="fa-solid fa-box"></i> Stock del PDV
    </a>

    <a class="modulo-btn" href="inventario_inicial.php?id=<?php echo $id_pdv; ?>">
        <i class="fa-solid fa-warehouse"></i> Inventario Inicial
    </a>

    <a class="modulo-btn" href="listado_inventarios.php?id=<?php echo $id_pdv; ?>">
        <i class="fa-solid fa-calendar-days"></i> Listado de Inventarios
    </a>

    <a class="modulo-btn" href="ordenes_traspaso.php?id=<?php echo $id_pdv; ?>">
        <i class="fa-solid fa-right-left"></i> Órdenes de Traspaso
    </a>

    <a class="modulo-btn" href="ordenes_produccion.php?id=<?php echo $id_pdv; ?>">
        <i class="fa-solid fa-industry"></i> Órdenes de Producción
    </a>

    <a class="modulo-btn" href="ordenes_compra.php?id=<?php echo $id_pdv; ?>">
        <i class="fa-solid fa-cart-shopping"></i> Órdenes de Compra
    </a>

    <a class="modulo-btn" href="reposicion_de_inventario.php?id=<?php echo $id_pdv; ?>">
        <i class="fa-solid fa-truck-moving"></i> Reposición de Inventario
    </a>

    <a class="modulo-btn" href="informes_de_inventario.php?id=<?php echo $id_pdv; ?>">
        <i class="fa-solid fa-chart-column"></i> Informes
    </a>

</div>

</div>

<script>
function confirmarSalida(){
    let confirmar = confirm("¿Deseas salir del módulo del Punto de Venta?");
    if(confirmar){
        window.location.href = "logout_crear_pdv.php";
    }
}
</script>

</body>
</html>

<?php $conn->close(); ?>