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

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Entradas de Productos</h2>

    <a href="agregar.php" class="btn btn-success">
        + Nueva Entrada
    </a>
</div>

<div class="row mb-3">
    <div class="col-md-4">
        <input type="text" id="buscarEntrada" class="form-control" placeholder="🔍 Buscar entrada...">
    </div>
</div>

<div class="card">
<div class="card-body">

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>Fecha</th>
<th>Producto</th>
<th>Proveedor</th>
<th>Cantidad</th>
<th>Observación</th>

</tr>

</thead>

<tbody>

<?php

$sql="SELECT
e.*,
p.nombre AS producto,
pr.nombre AS proveedor

FROM entradas e

INNER JOIN productos p
ON e.id_producto=p.id_producto

INNER JOIN proveedores pr
ON e.id_proveedor=pr.id_proveedor

ORDER BY e.id_entrada DESC";

$resultado=$conexion->query($sql);

if($resultado->num_rows>0){

while($fila=$resultado->fetch_assoc()){

?>

<tr>

<td><?= date('d/m/Y H:i', strtotime($fila['fecha'])); ?></td>
<td><?= $fila['producto']; ?></td>
<td><?= $fila['proveedor']; ?></td>
<td><?= $fila['cantidad']; ?></td>
<td><?= $fila['observacion']; ?></td>

</tr>

<?php

}

}else{

?>

<tr>
<td colspan="5" class="text-center">
No existen entradas registradas.
</td>
</tr>

<?php } ?>

</tbody>

</table>

</div>
</div>

<script>

document.getElementById("buscarEntrada").addEventListener("keyup",function(){

let filtro=this.value.toLowerCase();

document.querySelectorAll("tbody tr").forEach(function(fila){

fila.style.display=fila.innerText.toLowerCase().includes(filtro)?"":"none";

});

});

</script>

<?php include("../includes/footer.php"); ?>