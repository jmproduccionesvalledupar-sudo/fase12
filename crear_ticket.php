<?php
error_reporting(E_ALL);
ini_set('display_errors',1);

$conn = new mysqli("localhost","root","","proyecto_sri");

if($conn->connect_error){
    die("Error de conexión: ".$conn->connect_error);
}

if($_SERVER["REQUEST_METHOD"]=="POST"){
    
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $correo = $conn->real_escape_string($_POST['correo']);
    $tipo = $conn->real_escape_string($_POST['tipo']);
    $descripcion = $conn->real_escape_string($_POST['descripcion']);

    $sql = "INSERT INTO tickets(nombre,correo,tipo,descripcion) 
            VALUES('$nombre','$correo','$tipo','$descripcion')";
    
    if($conn->query($sql)){
        echo "<script>alert('Reporte enviado correctamente');</script>";
    } else {
        echo "Error: ".$conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Módulo - Reportar Problema</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:"Poppins", sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:
    linear-gradient(rgba(0, 0, 0, 0.31), rgba(0, 0, 0, 0.32)),
    url("fondo_admin_soporte_tecnico.jpg") no-repeat center center/cover;
}

.container{
    width:90%;
    max-width:800px;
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

form{
    display:flex;
    flex-direction:column;
    gap:18px;
    margin-bottom:35px;
}

input, select, textarea{
    padding:12px;
    border:none;
    border-radius:10px;
    background:rgba(255,255,255,0.15);
    color:white;
    font-size:14px;
    outline:none;
}

input::placeholder,
textarea::placeholder{
    color:#ddd;
}

select option{
    color:black;
    background:white;
}

textarea{
    resize:none;
    height:100px;
}

button{
    padding:14px;
    border:none;
    border-radius:12px;
    background:#0f3d46;
    color:white;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
    font-size:15px;
}

button:hover{
    background:#145b66;
    transform:translateY(-4px);
    box-shadow:0 10px 20px rgba(0,0,0,0.5);
}

/* SECCIÓN SOPORTE */
.soporte-info{
    margin-top:20px;
    padding-top:20px;
    border-top:1px solid rgba(255,255,255,0.3);
    display:flex;
    flex-direction:column;
    gap:15px;
    font-size:15px;
}

.soporte-item{
    display:flex;
    align-items:center;
    gap:10px;
}

.soporte-item i{
    font-size:18px;
}

/* ANIMACIÓN */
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
        <i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión
    </div>

    <h1>Reportar un Problema</h1>

    <form method="POST">

        <input type="text" name="nombre" placeholder="Nombre completo" required>

        <input type="email" name="correo" placeholder="Correo electrónico" required>

        <select name="tipo" required>
            <option value="">Tipo de problema</option>
            <option>Problema técnico</option>
            <option>Error del sistema</option>
            <option>Solicitud de acceso</option>
        </select>

        <textarea name="descripcion" placeholder="Describe el problema..." required></textarea>

        <button type="submit">
            <i class="fa-solid fa-paper-plane"></i> Enviar Reporte
        </button>

    </form>

    <!-- INFORMACIÓN DE SOPORTE -->
    <div class="soporte-info">
        <div class="soporte-item">
            <i class="fa-brands fa-whatsapp"></i>
            WhatsApp: +57 3015371851
        </div>
        <div class="soporte-item">
            <i class="fa-solid fa-envelope"></i>
            soportetecnico@sistemasri.com
        </div>
        <div class="soporte-item">
            <i class="fa-solid fa-phone"></i>
            Teléfono: +57 3015371851
        </div>
    </div>

</div>

<script>
function confirmarSalida() {
    let confirmar = confirm("¿Desea salir del módulo reportar problema?");
    
    if (confirmar) {
        window.location.href = "panel_admin_soporte_tecnico.php";
    }
}
</script>

</body>
</html>