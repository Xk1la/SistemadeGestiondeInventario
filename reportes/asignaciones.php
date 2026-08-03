<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

require_once("../config/conexion.php");

include("../includes/header.php");
include("../includes/sidebar.php");

// Total de asignaciones
$sql = "SELECT COUNT(*) AS total FROM asignaciones";
$resultado = $conexion->query($sql);
$total = $resultado->fetch_assoc()['total'];
?>

<div class="d-flex justify-content-between align-items-center mb-3">

    <h2>Reporte de Asignaciones</h2>

    <div class="d-flex gap-2" id="botonesReporte">

        <a href="excel_asignaciones.php" class="btn btn-success">
            📊 Excel
        </a>

        

        <button class="btn btn-primary" onclick="window.print()">
            🖨️ Imprimir
        </button>

    </div>

</div>

<div class="card mb-3">
    <div class="card-body">

        <h5>Total de asignaciones:
            <strong><?= $total; ?></strong>
        </h5>

        <div class="row mt-3 no-print">
            <div class="col-md-4">
                <input
                    type="text"
                    id="buscarAsignacion"
                    class="form-control"
                    placeholder="🔍 Buscar asignación...">
            </div>
        </div>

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
ON a.id_producto = p.id_producto

INNER JOIN trabajadores t
ON a.id_trabajador = t.id_trabajador

ORDER BY a.fecha DESC";

$resultado = $conexion->query($sql);

while($fila = $resultado->fetch_assoc()){

?>

<tr>

    <td><?= date('d/m/Y H:i', strtotime($fila['fecha'])); ?></td>
    <td><?= $fila['producto']; ?></td>
    <td><?= $fila['trabajador']; ?></td>
    <td><?= $fila['cantidad']; ?></td>
    <td><?= $fila['observacion']; ?></td>

</tr>

<?php } ?>

            </tbody>

        </table>

    </div>
</div>

<script>

document.getElementById("buscarAsignacion").addEventListener("keyup", function(){

    let filtro = this.value.toLowerCase();

    let filas = document.querySelectorAll("tbody tr");

    filas.forEach(function(fila){

        let texto = fila.innerText.toLowerCase();

        fila.style.display = texto.includes(filtro) ? "" : "none";

    });

});

</script>

<?php include("../includes/footer.php"); ?>