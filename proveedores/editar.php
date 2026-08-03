<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

require_once("../config/conexion.php");

$id = intval($_GET['id']);

$sql = "SELECT * FROM proveedores WHERE id_proveedor=$id";
$resultado = $conexion->query($sql);

if($resultado->num_rows==0){
    header("Location: index.php");
    exit();
}

$proveedor = $resultado->fetch_assoc();

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<h2 class="mb-4">Editar Proveedor</h2>

<div class="card">
<div class="card-body">

<form action="actualizar.php" method="POST">

<input type="hidden" name="id_proveedor" value="<?= $proveedor['id_proveedor']; ?>">

<div class="row">

<div class="col-md-6 mb-3">
<label>Nombre</label>
<input type="text" name="nombre" class="form-control" value="<?= $proveedor['nombre']; ?>" required>
</div>

<div class="col-md-6 mb-3">
<label>RUT</label>
<input type="text" name="rut" class="form-control" value="<?= $proveedor['rut']; ?>" required>
</div>

<div class="col-md-6 mb-3">
<label>Teléfono</label>
<input type="text" name="telefono" class="form-control" value="<?= $proveedor['telefono']; ?>">
</div>

<div class="col-md-6 mb-3">
<label>Correo</label>
<input type="email" name="correo" class="form-control" value="<?= $proveedor['correo']; ?>">
</div>

<div class="col-md-12 mb-3">
<label>Dirección</label>
<input type="text" name="direccion" class="form-control" value="<?= $proveedor['direccion']; ?>">
</div>

</div>

<button class="btn btn-primary">
Guardar Cambios
</button>

<a href="index.php" class="btn btn-secondary">
Cancelar
</a>

</form>

</div>
</div>

<?php include("../includes/footer.php"); ?>