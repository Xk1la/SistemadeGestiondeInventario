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
    <h2>Asignaciones</h2>

    <a href="agregar.php" class="btn btn-success">
        + Nueva Asignación
    </a>
</div>

<div class="row mb-3">
    <div class="col-md-4">
        <input type="text" id="buscarAsignacion" class="form-control" placeholder="🔍 Buscar asignación...">
    </div>
</div>

<div class="card">
<div class="card-body">

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>Fecha</th>
<th>Producto</th>
<th>Trabajador</th>
<th>Cantidad</th>
<th>Observación</th>

</tr>

</thead>

<tbody>

<?php

$sql = "SELECT
a.*,
p.nombre AS producto,
CONCAT(t.nombres,' ',t.apellidos) AS trabajador

FROM asignaciones a

INNER JOIN productos p
ON a.id_producto=p.id_producto

INNER JOIN trabajadores t
ON a.id_trabajador=t.id_trabajador

ORDER BY a.id_asignacion DESC";

$resultado = $conexion->query($sql);

if($resultado->num_rows>0){

while($fila=$resultado->fetch_assoc()){

?>

<tr>

<td><?= date('d/m/Y H:i', strtotime($fila['fecha'])); ?></td>
<td><?= $fila['producto']; ?></td>
<td><?= $fila['trabajador']; ?></td>
<td><?= $fila['cantidad']; ?></td>
<td><?= $fila['observacion']; ?></td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="5" class="text-center">
No existen asignaciones registradas.
</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>
</div>

<script>

document.getElementById("buscarAsignacion").addEventListener("keyup",function(){

let filtro=this.value.toLowerCase();

document.querySelectorAll("tbody tr").forEach(function(fila){

fila.style.display=fila.innerText.toLowerCase().includes(filtro)?"":"none";

});

});

</script>

<?php include("../includes/footer.php"); ?>