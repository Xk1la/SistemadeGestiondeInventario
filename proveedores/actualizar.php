<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

require_once("../config/conexion.php");

$id = intval($_POST['id_proveedor']);

$nombre=$_POST['nombre'];
$rut=$_POST['rut'];
$telefono=$_POST['telefono'];
$correo=$_POST['correo'];
$direccion=$_POST['direccion'];

$sql="SELECT id_proveedor FROM proveedores
WHERE rut='$rut'
AND id_proveedor<>$id";

$resultado=$conexion->query($sql);

if($resultado->num_rows>0){

echo "<script>
alert('Ese RUT ya existe');
history.back();
</script>";

exit();

}

$sql="UPDATE proveedores SET

nombre='$nombre',
rut='$rut',
telefono='$telefono',
correo='$correo',
direccion='$direccion'

WHERE id_proveedor=$id";

if($conexion->query($sql)){

header("Location:index.php");

}else{

echo "<script>
alert('Error al actualizar');
history.back();
</script>";

}
?>