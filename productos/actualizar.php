<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

require_once("../config/conexion.php");

$id = intval($_POST['id_producto']);

$codigo = trim($_POST['codigo']);
$nombre = trim($_POST['nombre']);
$descripcion = trim($_POST['descripcion']);
$categoria = trim($_POST['categoria']);
$unidad_medida = trim($_POST['unidad_medida']);
$stock = intval($_POST['stock']);
$stock_minimo = intval($_POST['stock_minimo']);

// Verificar si el código ya existe en otro producto
$sql = "SELECT id_producto FROM productos
        WHERE codigo='$codigo'
        AND id_producto<>$id";

$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
    echo "<script>
            alert('Ese código ya está registrado.');
            history.back();
          </script>";
    exit();
}

$sql = "UPDATE productos SET

codigo='$codigo',
nombre='$nombre',
descripcion='$descripcion',
categoria='$categoria',
unidad_medida='$unidad_medida',
stock='$stock',
stock_minimo='$stock_minimo'

WHERE id_producto=$id";

if ($conexion->query($sql)) {

    header("Location: index.php");

} else {

    echo "<script>
            alert('Error al actualizar el producto.');
            history.back();
          </script>";

}