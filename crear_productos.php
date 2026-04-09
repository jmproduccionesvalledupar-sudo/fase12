<?php
error_reporting(E_ALL);
ini_set('display_errors',1);

$conn = new mysqli("localhost","root","","proyecto_sri");

if($conn->connect_error){
    die("Error de conexión: ".$conn->connect_error);
}

/* =========================
   GENERAR CÓDIGO SECUENCIAL
   ========================= */

$codigo_generado = "0001";

$sql_codigo = "SELECT codigo_producto FROM productos 
               ORDER BY codigo_producto DESC LIMIT 1";

$resultado_codigo = $conn->query($sql_codigo);

if($resultado_codigo && $resultado_codigo->num_rows > 0){
    
    $fila = $resultado_codigo->fetch_assoc();
    $ultimo_codigo = intval($fila['codigo_producto']);
    $nuevo_codigo = $ultimo_codigo + 1;

    $codigo_generado = str_pad($nuevo_codigo, 4, "0", STR_PAD_LEFT);
}

/* =========================
   GUARDAR PRODUCTO
   ========================= */

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $categoria = $conn->real_escape_string($_POST['categoria']);
    $codigo = $conn->real_escape_string($_POST['codigo']);
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $unidad = $conn->real_escape_string($_POST['unidad']);

    $sql = "INSERT INTO productos (categoria, codigo_producto, nombre_producto, unidad_medida)
            VALUES ('$categoria','$codigo','$nombre','$unidad')";

    if($conn->query($sql)){
        echo "<script>
                alert('Producto guardado correctamente');
                window.location='crear_productos.php';
              </script>";
        exit();
    }else{
        echo "Error: ".$conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Módulo - Crear Producto</title>

<!-- FONT AWESOME -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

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
    linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.36)),
    url("fondo_crear_productos.jpg") no-repeat center center/cover;
}

.container{
    width:90%;
    max-width:700px;
    padding:50px;
    border-radius:20px;
    backdrop-filter:blur(15px);
    background:rgba(255,255,255,0.08);
    box-shadow:0 8px 32px rgba(0,0,0,0.4);
    color:white;
    animation:fadeIn 1s ease-in-out;
    position:relative;
}

h1{
    text-align:center;
    margin-bottom:30px;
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

form{
    display:flex;
    flex-direction:column;
    gap:18px;
}

input, select{
    padding:12px;
    border:none;
    border-radius:10px;
    background:rgba(255,255,255,0.15);
    color:white;
    font-size:14px;
    outline:none;
}

input::placeholder{
    color:#ddd;
}

select option{
    color:black;
    background:white;
}

.buttons{
    display:flex;
    justify-content:center;
    gap:20px;
    margin-top:25px;
}

button{
    padding:12px 25px;
    border:none;
    border-radius:12px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
    font-size:14px;
    background:#0f3d46;
    color:white;
}

button:hover{
    background:#145b66;
    transform:translateY(-4px);
}

@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateY(30px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}
</style>
</head>
<body>

<div class="container">

     <div class="logout" onclick="confirmarSalida()">
        <i class="fa-solid fa-right-from-bracket"></i>
        Cerrar Sesión
    </div>

    <h1>Crear Nuevo Producto</h1>

    <form method="POST">

        <input type="text" name="categoria" placeholder="Categoría" required>

        <input type="text" name="codigo"
               value="<?php echo $codigo_generado; ?>"
               readonly>

        <input type="text" name="nombre" placeholder="Nombre del producto" required>

        <select name="unidad" required>
            <option value="">Unidad de Medida</option>
            <option>Unidad</option>
            <option>Paquete</option>
            <option>Caja</option>
            <option>Kilogramo</option>
            <option>Gramo</option>
            <option>Litro</option>
            <option>Mililitro</option>
        </select>

        <div class="buttons">
            <button type="submit">Guardar</button>
            <button type="reset">Cancelar</button>
        </div>

    </form>

</div>

<script>
function confirmarSalida(){
    let confirmar = confirm("¿Deseas salir del módulo crear producto?");
    if(confirmar){
        window.location.href="panel_admin_inventario.php";
    }
}
</script>

</body>
</html>