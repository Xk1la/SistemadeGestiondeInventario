<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

require_once("../config/conexion.php");

$rut = trim($_POST['rut']);
$nombres = trim($_POST['nombres']);
$apellidos = trim($_POST['apellidos']);
$cargo = trim($_POST['cargo']);
$telefono = trim($_POST['telefono']);
$correo = trim($_POST['correo']);
$estado = trim($_POST['estado']);

// Verificar si el RUT ya existe
$sql = "SELECT * FROM trabajadores WHERE rut='$rut'";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
    echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'RUT ya registrado',
                text: 'Ya existe un trabajador con ese RUT.'
            }).then(() => {
                window.history.back();
            });
          </script>";
    exit();
}

$sql = "INSERT INTO trabajadores
(rut, nombres, apellidos, cargo, telefono, correo, estado)
VALUES
('$rut','$nombres','$apellidos','$cargo','$telefono','$correo','$estado')";

if ($conexion->query($sql)) {

    header("Location: index.php");

} else {

    echo "<script>
            alert('Error al guardar el trabajador.');
            history.back();
          </script>";

}