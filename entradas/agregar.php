<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

require_once("../config/conexion.php");

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<h2 class="mb-4">Nueva Entrada</h2>

<div class="card">
<div class="card-body">

<form action="guardar.php" method="POST">

<div class="row">

<div class="col-md-6 mb-3">
<label>Producto</label>

<select name="id_producto" class="form-control" required>

<option value="">Seleccione...</option>

<?php

$sql="SELECT id_producto,nombre FROM productos ORDER BY nombre";
$resultado=$conexion->query($sql);

while($fila=$resultado->fetch_assoc()){

?>

<option value="<?= $fila['id_producto']; ?>">
<?= $fila['nombre']; ?>
</option>

<?php } ?>

</select>

</div>

<div class="col-md-6 mb-3">

<label>Proveedor</label>

<select name="id_proveedor" class="form-control" required>

<option value="">Seleccione...</option>

<?php

$sql="SELECT id_proveedor,nombre FROM proveedores ORDER BY nombre";
$resultado=$conexion->query($sql);

while($fila=$resultado->fetch_assoc()){

?>

<option value="<?= $fila['id_proveedor']; ?>">
<?= $fila['nombre']; ?>
</option>

<?php } ?>

</select>

</div>

<div class="col-md-4 mb-3">
<label>Cantidad</label>
<input
type="number"
name="cantidad"
class="form-control"
min="1"
required>
</div>

<div class="col-md-4 mb-3">
<label>Fecha</label>
<input
type="date"
name="fecha"
class="form-control"
value="<?= date('Y-m-d'); ?>"
required>
</div>

<div class="col-md-12 mb-3">
<label>Observación</label>

<textarea
name="observacion"
class="form-control"
rows="3"></textarea>

</div>

</div>

<button class="btn btn-success">
Guardar Entrada
</button>

<a href="index.php" class="btn btn-secondary">
Cancelar
</a>

</form>

</div>
</div>

<?php include("../includes/footer.php"); ?>