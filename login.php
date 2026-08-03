<?php
session_start();
require_once("config/conexion.php");

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $usuario = trim($_POST['usuario']);
    $password = trim($_POST['password']);

    $sql = "SELECT *
            FROM usuarios
            WHERE usuario='$usuario'
            AND password='$password'
            AND estado='Activo'";

    $resultado = $conexion->query($sql);

    if($resultado && $resultado->num_rows > 0){

        $user = $resultado->fetch_assoc();

        $_SESSION['id_usuario'] = $user['id_usuario'];
        $_SESSION['nombre'] = $user['nombre'];
        $_SESSION['usuario'] = $user['usuario'];
        $_SESSION['rol'] = $user['rol'];

        header("Location: dashboard/index.php");
        exit();

    }else{

        $error = "Usuario, contraseña incorrectos o usuario inactivo.";

    }

}
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Sistema de Gestión de Inventario</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>

body{

margin:0;
height:100vh;

display:flex;
justify-content:center;
align-items:center;

background:linear-gradient(135deg,#0f172a,#1d4ed8,#2563eb);

font-family:Segoe UI,Tahoma,sans-serif;

}

.login-box{

width:420px;

background:#fff;

padding:40px;

border-radius:20px;

box-shadow:0 20px 50px rgba(0,0,0,.35);

animation:fade .6s;

}

@keyframes fade{

from{

opacity:0;
transform:translateY(20px);

}

to{

opacity:1;
transform:translateY(0);

}

}

.logo{

width:90px;
height:90px;

margin:auto;
margin-bottom:20px;

background:#0d6efd;

border-radius:50%;

display:flex;
justify-content:center;
align-items:center;

color:white;

font-size:42px;

}

h2{

text-align:center;
font-weight:bold;
margin-bottom:5px;

}

.subtitulo{

text-align:center;
color:#6c757d;
margin-bottom:30px;

}

.form-control{

height:50px;

}

.btn-login{

height:50px;

font-size:18px;

font-weight:bold;

}

.footer{

margin-top:20px;

text-align:center;

font-size:13px;

color:#888;

}

</style>

</head>

<body>

<div class="login-box">

<div class="logo">

<i class="fa-solid fa-boxes-stacked"></i>

</div>

<h2>Sistema Inventario</h2>

<p class="subtitulo">

Inicie sesión para continuar

</p>

<form method="POST">

<div class="mb-3">

<label class="form-label">

Usuario

</label>

<input
type="text"
name="usuario"
class="form-control"
placeholder="Ingrese su usuario"
required>

</div>

<div class="mb-4">

<label class="form-label">

Contraseña

</label>

<div class="input-group">

<input
type="password"
name="password"
id="password"
class="form-control"
placeholder="Ingrese su contraseña"
required>

<button
type="button"
class="btn btn-outline-secondary"
onclick="mostrarPassword()">

<i class="fa-solid fa-eye"></i>

</button>

</div>

</div>

<button
class="btn btn-primary w-100 btn-login">

<i class="fa-solid fa-right-to-bracket"></i>

Ingresar

</button>

</form>

<div class="footer">

Sistema de Gestión de Inventario © <?= date("Y"); ?>

</div>

</div>

<script>

function mostrarPassword(){

let x=document.getElementById("password");

if(x.type==="password"){

x.type="text";

}else{

x.type="password";

}

}

</script>

<?php if($error!=""){ ?>

<script>

Swal.fire({

icon:'error',

title:'Acceso denegado',

text:'<?= $error ?>',

confirmButtonColor:'#0d6efd'

});

</script>

<?php } ?>

</body>

</html>