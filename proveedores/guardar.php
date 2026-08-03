<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

require_once("../config/conexion.php");

$nombre = trim($_POST['nombre']);
$rut = trim($_POST['rut']);
$telefono = trim($_POST['telefono']);
$correo = trim($_POST['correo']);
$direccion = trim($_POST['direccion']);

// Verificar si el RUT ya existe
$sql = "SELECT * FROM proveedores WHERE rut='$rut'";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {

    echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'RUT ya registrado',
                text: 'Ya existe un proveedor con ese RUT.'
            }).then(() => {
                window.history.back();
            });
          </script>";
    exit();
}

// Guardar proveedor
$sql = "INSERT INTO proveedores
(nombre, rut, telefono, correo, direccion)
VALUES
('$nombre','$rut','$telefono','$correo','$direccion')";

if ($conexion->query($sql)) {

    header("Location: index.php");

} else {

    echo "<script>
            alert('Error al guardar el proveedor.');
            history.back();
          </script>";

}
?>