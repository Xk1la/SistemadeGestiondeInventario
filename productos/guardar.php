<?php
require_once("../config/conexion.php");

$codigo = $_POST['codigo'];
$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];
$categoria = $_POST['categoria'];
$unidad = $_POST['unidad'];
$ubicacion = $_POST['ubicacion'];
$stock = $_POST['stock'];
$stock_minimo = $_POST['stock_minimo'];

$consulta = $conexion->query("SELECT id_producto FROM productos WHERE codigo = '$codigo'");

if ($consulta->num_rows > 0) {
    echo "<script>
        alert('El código del producto ya está registrado.');
        window.history.back();
    </script>";
    exit();
}

$sql = "INSERT INTO productos
(codigo, nombre, descripcion, categoria, unidad_medida, ubicacion, stock, stock_minimo, estado)
VALUES
('$codigo', '$nombre', '$descripcion', '$categoria', '$unidad', '$ubicacion', '$stock', '$stock_minimo', 'Activo')";

if ($conexion->query($sql)) {
    header("Location: index.php");
    exit();
} else {
    echo "<script>
        alert('Ocurrió un error al guardar el producto.');
        window.history.back();
    </script>";
}