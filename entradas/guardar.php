<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

require_once("../config/conexion.php");

$id_producto = $_POST['id_producto'];
$id_proveedor = $_POST['id_proveedor'];
$cantidad = $_POST['cantidad'];
$observacion = $_POST['observacion'];

// Registrar entrada
$sql = "INSERT INTO entradas
(id_producto,id_proveedor,cantidad,fecha,observacion)
VALUES
('$id_producto','$id_proveedor','$cantidad',NOW(),'$observacion')";

if($conexion->query($sql)){

    // Actualizar stock
    $sql = "UPDATE productos
            SET stock = stock + $cantidad
            WHERE id_producto = $id_producto";

    $conexion->query($sql);

    header("Location: index.php");
    exit();

}else{

    echo "Error al registrar la entrada.";

}
?>