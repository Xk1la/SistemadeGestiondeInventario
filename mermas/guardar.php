<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

require_once("../config/conexion.php");

$id_producto = intval($_POST['id_producto']);
$cantidad = intval($_POST['cantidad']);
$motivo = $conexion->real_escape_string($_POST['motivo']);
$observacion = $conexion->real_escape_string($_POST['observacion']);

$sql = "SELECT stock FROM productos WHERE id_producto=$id_producto";
$resultado = $conexion->query($sql);

if($resultado->num_rows==0){

die("Producto no encontrado.");

}

$producto = $resultado->fetch_assoc();
$stock = $producto['stock'];

if($cantidad>$stock){

echo "<script>

alert('Stock insuficiente.');

window.location='agregar.php';

</script>";

exit();

}

$sql="INSERT INTO mermas
(id_producto,cantidad,motivo,observacion,fecha)

VALUES

($id_producto,$cantidad,'$motivo','$observacion',NOW())";

if(!$conexion->query($sql)){

die($conexion->error);

}

$sql="UPDATE productos

SET stock=stock-$cantidad

WHERE id_producto=$id_producto";

if(!$conexion->query($sql)){

die($conexion->error);

}

header("Location:index.php");
exit();

?>