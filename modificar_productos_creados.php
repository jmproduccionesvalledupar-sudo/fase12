<?php
error_reporting(E_ALL);
ini_set('display_errors',1);

$conn = new mysqli("localhost","root","","proyecto_sri");

if($conn->connect_error){
    die("Error de conexión: ".$conn->connect_error);
}

$mensaje = "";
$tipo_mensaje = "";
$producto = null;

/* BUSCAR */
if(isset($_POST['buscar'])){
    $busqueda = $conn->real_escape_string($_POST['busqueda']);

    $sql = "SELECT * FROM productos 
            WHERE codigo_producto='$busqueda'
            OR nombre_producto LIKE '%$busqueda%'
            LIMIT 1";

    $result = $conn->query($sql);

    if($result->num_rows > 0){
        $producto = $result->fetch_assoc();
    }else{
        $mensaje = "Producto no encontrado";
        $tipo_mensaje = "error";
    }
}

/* ACTUALIZAR */
if(isset($_POST['actualizar'])){
    $codigo = $_POST['codigo_original'];
    $categoria = $_POST['categoria'];
    $nombre = $_POST['nombre'];
    $unidad = $_POST['unidad'];

    $sql_update = "UPDATE productos 
                   SET categoria='$categoria',
                       nombre_producto='$nombre',
                       unidad_medida='$unidad'
                   WHERE codigo_producto='$codigo'";

    if($conn->query($sql_update)){
        $mensaje = "Producto actualizado correctamente ✅";
        $tipo_mensaje = "success";
    }else{
        $mensaje = "Error al actualizar";
        $tipo_mensaje = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Modificar Producto</title>

<!-- FONT AWESOME -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:
    linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
    url("fondo_modificar_productos_creados.jpg") no-repeat center center/cover;
}

.container{
    width:680px; /* MÁS PEQUEÑO */
    padding:30px 40px;
    border-radius:16px;
    background:rgba(116, 113, 113, 0.4);
    backdrop-filter:blur(10px);
    color:white;
    position:relative;
}

h1{
    text-align:center;
    margin-bottom:25px;
    font-weight:500;
    font-size:20px; /* MÁS PEQUEÑO */
}

.logout{
    position:absolute;
    top:20px;
    right:20px;
    background:rgba(255,255,255,0.15);
    padding:6px 12px;
    border-radius:10px;
    cursor:pointer;
    font-size:16px; /* MÁS PEQUEÑO */
    transition:0.3s;
    display:flex;
    align-items:center;
    gap:6px;
}

.logout:hover{
    background:#ff4d4d;
    transform: translateY(-3px);
    box-shadow: 0 6px 14px rgba(0,0,0,0.4);
}
}

.buscador{
    display:flex;
    align-items:center;
    gap:15px;
    margin-bottom:18px;
    font-size:13px;
}

.buscador input{
    flex:1;
    padding:7px;
    border-radius:6px;
    border:none;
    font-size:13px;
}

.buscador button{
    padding:7px 18px;
    border:none;
    border-radius:8px;
    background:#2e7d78;
    color:white;
    cursor:pointer;
    font-size:13px;
    transition:0.3s;
}

.buscador button:hover{
    background:#246864;
}

hr{
    margin:18px 0;
    border:1px solid rgba(255,255,255,0.25);
}

.form-grid{
    display:grid;
    grid-template-columns:170px 1fr;
    gap:12px 18px;
    align-items:center;
    font-size:13px;
}

.form-grid input{
    padding:7px;
    border:none;
    border-radius:8px;
    font-size:13px;
}

.botones{
    margin-top:25px;
    display:flex;
    justify-content:center;
    gap:25px;
}

.botones button{
    width:160px; /* MÁS PEQUEÑOS */
    padding:9px;
    border:none;
    border-radius:10px;
    background:#2e7d78;
    color:white;
    font-size:13px;
    cursor:pointer;
    transition:0.3s;
}

.botones button:hover{
    background:#246864;
}

.cancelar{
    background:#555;
}

.cancelar:hover{
    background:#444;
}

.mensaje{
    text-align:center;
    margin-bottom:12px;
    font-weight:bold;
    font-size:13px;
}

.success{ color:#00ffcc; }
.error{ color:#ff6b6b; }

</style>

</head>
<body>

<div class="container">

<div class="logout" onclick="confirmarSalida()">
    <i class="fas fa-sign-out-alt"></i>
    Cerrar Sesión
</div>

<h1>Modificar Producto</h1>

<?php if($mensaje != ""){ ?>
    <div class="mensaje <?php echo $tipo_mensaje; ?>">
        <?php echo $mensaje; ?>
    </div>
<?php } ?>

<form method="POST">

<div class="buscador">
    <label>Buscar por nombre o ID:</label>
    <input type="text" name="busqueda" required>
    <button type="submit" name="buscar">Buscar</button>
</div>

</form>

<?php if($producto != null){ ?>

<hr>

<form method="POST">

<input type="hidden" name="codigo_original"
       value="<?php echo $producto['codigo_producto']; ?>">

<div class="form-grid">

<label>ID del producto:</label>
<input type="text"
       value="<?php echo $producto['codigo_producto']; ?>" disabled>

<label>Categoría:</label>
<input type="text" name="categoria"
       value="<?php echo $producto['categoria']; ?>" required>

<label>Nombre:</label>
<input type="text" name="nombre"
       value="<?php echo $producto['nombre_producto']; ?>" required>

<label>Unidad de medida:</label>
<input type="text" name="unidad"
       value="<?php echo $producto['unidad_medida']; ?>" required>

</div>

<div class="botones">
    <button type="submit" name="actualizar">Guardar</button>
    <button type="button" class="cancelar"
            onclick="location.href='modificar_productos_creados.php'">
        Cancelar
    </button>
</div>

</form>

<?php } ?>

</div>

<script>
function confirmarSalida(){
    if(confirm("¿Deseas salir del módulo modificar productos?")){
        window.location.href="panel_admin_inventario.php";
    }
}
</script>

</body>
</html>