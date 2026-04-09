<?php
error_reporting(E_ALL);
ini_set('display_errors',1);

$conn = new mysqli("localhost","root","","proyecto_sri");

if($conn->connect_error){
    die("Error de conexión: ".$conn->connect_error);
}

/* =========================
   FILTROS
   ========================= */

$where = "WHERE 1=1";

if(isset($_GET['nombre']) && $_GET['nombre'] != ""){
    $nombre = $conn->real_escape_string($_GET['nombre']);
    $where .= " AND nombre_producto LIKE '%$nombre%'";
}

if(isset($_GET['categoria']) && $_GET['categoria'] != ""){
    $categoria = $conn->real_escape_string($_GET['categoria']);
    $where .= " AND categoria LIKE '%$categoria%'";
}

if(isset($_GET['codigo']) && $_GET['codigo'] != ""){
    $codigo = $conn->real_escape_string($_GET['codigo']);
    $where .= " AND codigo_producto LIKE '%$codigo%'";
}

$sql = "SELECT * FROM productos $where ORDER BY codigo_producto ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Módulo - Ver Productos</title>

<!-- FONT AWESOME -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

html, body{
    height:100%;
    overflow:hidden;
}

body{
    display:flex;
    justify-content:center;
    align-items:center;
    background:
    linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.36)),
    url("fondo_ver_productos_creados.jpg") no-repeat center center/cover;
}

.container{
    width:95%;
    max-width:1100px;
    height:90vh;
    padding:40px;
    border-radius:20px;
    backdrop-filter:blur(15px);
    background:rgba(87, 81, 81, 0.34);
    box-shadow:0 8px 32px rgba(0,0,0,0.4);
    color:white;
    animation:fadeIn 1s ease-in-out;
    position:relative;
    display:flex;
    flex-direction:column;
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
    cursor:pointer;
    transition:0.3s;
    font-size:14px;
    display:flex;
    align-items:center;
    gap:8px;
}

.logout:hover{
    background:#ff4d4d;
    transform:scale(1.05);
}

.filtros{
    display:flex;
    gap:15px;
    flex-wrap:wrap;
    margin-bottom:20px;
}

.filtros input{
    padding:10px;
    border:none;
    border-radius:8px;
    background:rgba(255,255,255,0.15);
    color:white;
    outline:none;
}

.filtros input::placeholder{
    color:#ddd;
}

.filtros button{
    padding:10px 20px;
    border:none;
    border-radius:8px;
    background:#0f3d46;
    color:white;
    cursor:pointer;
    transition:0.3s;
}

.filtros button:hover{
    background:#145b66;
}

.btn-mostrar{
    padding:10px 20px;
    border-radius:8px;
    background:#0f3d46;
    color:white;
    text-decoration:none;
    display:flex;
    align-items:center;
    transition:0.3s;
}

.btn-mostrar:hover{
    background:#706f6f;
}

.tabla-scroll{
    flex:1;
    overflow-y:auto;
    border-radius:12px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:rgba(255,255,255,0.1);
}

th, td{
    padding:12px;
    text-align:center;
}

th{
    background:rgba(12, 43, 39, 0.6);
    position:sticky;
    top:0;
}

tr:nth-child(even){
    background:rgba(255,255,255,0.05);
}

tr:hover{
    background:rgba(255,255,255,0.15);
}

.tabla-scroll::-webkit-scrollbar{
    width:8px;
}

.tabla-scroll::-webkit-scrollbar-thumb{
    background:rgba(255,255,255,0.4);
    border-radius:10px;
}

@keyframes fadeIn{
    from{ opacity:0; transform:translateY(30px);}
    to{ opacity:1; transform:translateY(0);}
}
</style>
</head>
<body>

<div class="container">

    <div class="logout" onclick="confirmarSalida()">
        <i class="fa-solid fa-right-from-bracket"></i>
        Cerrar Sesión
    </div>

    <h1>Lista de Productos del inventario</h1>

    <form method="GET" class="filtros">
        <input type="text" name="codigo" placeholder="Código de producto"
               value="<?php echo isset($_GET['codigo']) ? $_GET['codigo'] : ''; ?>">

        <input type="text" name="nombre" placeholder="Nombre del producto"
               value="<?php echo isset($_GET['nombre']) ? $_GET['nombre'] : ''; ?>">

        <input type="text" name="categoria" placeholder="Categoría"
               value="<?php echo isset($_GET['categoria']) ? $_GET['categoria'] : ''; ?>">

        <button type="submit">
            <i class="fa-solid fa-filter"></i> Filtrar
        </button>

        <a href="ver_productos.php" class="btn-mostrar">
            <i class="fa-solid fa-list"></i> Mostrar toda la lista
        </a>
    </form>

    <div class="tabla-scroll">
        <table>
            <tr>
                <th>Código</th>
                <th>Categoría</th>
                <th>Nombre</th>
                <th>Unidad</th>
            </tr>

            <?php
            if($result && $result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    echo "<tr>
                            <td>".$row['codigo_producto']."</td>
                            <td>".$row['categoria']."</td>
                            <td>".$row['nombre_producto']."</td>
                            <td>".$row['unidad_medida']."</td>
                          </tr>";
                }
            }else{
                echo "<tr><td colspan='4'>No se encontraron productos</td></tr>";
            }
            ?>
        </table>
    </div>

</div>

<script>
function confirmarSalida(){
    let confirmar = confirm("¿Deseas salir del módulo ver productos?");
    if(confirmar){
        window.location.href="panel_admin_inventario.php";
    }
}
</script>

</body>
</html>