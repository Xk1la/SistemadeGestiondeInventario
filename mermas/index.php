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
    <h2>Mermas</h2>

    <a href="agregar.php" class="btn btn-success">
        + Nueva Merma
    </a>
</div>

<div class="row mb-3">
    <div class="col-md-4">
        <input type="text" id="buscarMerma" class="form-control" placeholder="🔍 Buscar merma...">
    </div>
</div>

<div class="card">
<div class="card-body">

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>
<th>Fecha</th>
<th>Producto</th>
<th>Cantidad</th>
<th>Motivo</th>
<th>Observación</th>
</tr>

</thead>

<tbody>

<?php

$sql="SELECT
m.*,
p.nombre AS producto

FROM mermas m

INNER JOIN productos p
ON m.id_producto=p.id_producto

ORDER BY id_merma DESC";

$resultado=$conexion->query($sql);

if($resultado->num_rows>0){

while($fila=$resultado->fetch_assoc()){

?>

<tr>

<td><?= date('d/m/Y H:i',strtotime($fila['fecha'])); ?></td>
<td><?= $fila['producto']; ?></td>
<td><?= $fila['cantidad']; ?></td>
<td><?= $fila['motivo']; ?></td>
<td><?= $fila['observacion']; ?></td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="5" class="text-center">
No existen mermas registradas.
</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>
</div>

<script>

document.getElementById("buscarMerma").addEventListener("keyup",function(){

let filtro=this.value.toLowerCase();

document.querySelectorAll("tbody tr").forEach(function(fila){

fila.style.display=fila.innerText.toLowerCase().includes(filtro)?"":"none";

});

});

</script>

<?php include("../includes/footer.php"); ?>