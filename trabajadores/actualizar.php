<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

require_once("../config/conexion.php");

$id = intval($_POST['id_trabajador']);

$rut = trim($_POST['rut']);
$nombres = trim($_POST['nombres']);
$apellidos = trim($_POST['apellidos']);
$cargo = trim($_POST['cargo']);
$telefono = trim($_POST['telefono']);
$correo = trim($_POST['correo']);
$estado = trim($_POST['estado']);

// Verificar que el RUT no exista en otro trabajador
$sql = "SELECT id_trabajador
        FROM trabajadores
        WHERE rut='$rut'
        AND id_trabajador <> $id";

$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {

    echo "<script>
            alert('Ese RUT ya está registrado.');
            history.back();
          </script>";

    exit();
}

$sql = "UPDATE trabajadores SET

rut='$rut',
nombres='$nombres',
apellidos='$apellidos',
cargo='$cargo',
telefono='$telefono',
correo='$correo',
estado='$estado'

WHERE id_trabajador=$id";

if ($conexion->query($sql)) {

    header("Location: index.php");

} else {

    echo "<script>
            alert('Error al actualizar el trabajador.');
            history.back();
          </script>";

}