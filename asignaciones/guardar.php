<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

require_once("../config/conexion.php");

$id_producto   = intval($_POST['id_producto']);
$id_trabajador = intval($_POST['id_trabajador']);
$cantidad      = intval($_POST['cantidad']);
$observacion   = $conexion->real_escape_string(trim($_POST['observacion']));

// Consultar stock
$sql = "SELECT stock FROM productos WHERE id_producto = $id_producto";
$resultado = $conexion->query($sql);

if (!$resultado || $resultado->num_rows == 0) {
    die("Producto no encontrado.");
}

$producto = $resultado->fetch_assoc();
$stock = $producto['stock'];

// Validar stock
if ($cantidad > $stock) {

    echo "<script>
    alert('Stock insuficiente. Solo quedan $stock unidades.');
    window.location='agregar.php';
    </script>";

    exit();
}

// Registrar asignación
$sql = "INSERT INTO asignaciones
(id_producto,id_trabajador,cantidad,fecha,observacion)
VALUES
($id_producto,$id_trabajador,$cantidad,NOW(),'$observacion')";

if (!$conexion->query($sql)) {
    die("Error al guardar: " . $conexion->error);
}

// Descontar stock
$sql = "UPDATE productos
SET stock = stock - $cantidad
WHERE id_producto = $id_producto";

if (!$conexion->query($sql)) {
    die("Error al actualizar stock: " . $conexion->error);
}

header("Location: index.php");
exit();
?>