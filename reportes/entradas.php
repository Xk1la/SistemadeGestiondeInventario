<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

require_once("../config/conexion.php");

include("../includes/header.php");
include("../includes/sidebar.php");

// Total de entradas
$sql = "SELECT COUNT(*) AS total FROM entradas";
$resultado = $conexion->query($sql);
$total = $resultado->fetch_assoc()['total'];
?>

<div class="d-flex justify-content-between align-items-center mb-3">

    <h2>Reporte de Entradas</h2>

    <div class="d-flex gap-2" id="botonesReporte">

        <a href="excel_entradas.php" class="btn btn-success">
            📊 Excel
        </a>

        

        <button class="btn btn-primary" onclick="window.print()">
            🖨️ Imprimir
        </button>

    </div>

</div>

<div class="card mb-3">
    <div class="card-body">

        <h5>Total de entradas:
            <strong><?= $total; ?></strong>
        </h5>

       <div class="row mt-3 no-print">
            <div class="col-md-4">
                <input
                    type="text"
                    id="buscarEntrada"
                    class="form-control"
                    placeholder="🔍 Buscar entrada...">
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
                    <th>Proveedor</th>
                    <th>Cantidad</th>
                    <th>Observación</th>
                </tr>
            </thead>

            <tbody>

<?php

$sql = "SELECT
e.*,
p.nombre AS producto,
pr.nombre AS proveedor

FROM entradas e

INNER JOIN productos p
ON e.id_producto = p.id_producto

INNER JOIN proveedores pr
ON e.id_proveedor = pr.id_proveedor

ORDER BY e.fecha DESC";

$resultado = $conexion->query($sql);

while($fila = $resultado->fetch_assoc()){

?>

<tr>

    <td><?= date('d/m/Y H:i', strtotime($fila['fecha'])); ?></td>
    <td><?= $fila['producto']; ?></td>
    <td><?= $fila['proveedor']; ?></td>
    <td><?= $fila['cantidad']; ?></td>
    <td><?= $fila['observacion']; ?></td>

</tr>

<?php } ?>

            </tbody>

        </table>

    </div>
</div>

<script>

document.getElementById("buscarEntrada").addEventListener("keyup", function(){

    let filtro = this.value.toLowerCase();

    let filas = document.querySelectorAll("tbody tr");

    filas.forEach(function(fila){

        let texto = fila.innerText.toLowerCase();

        fila.style.display = texto.includes(filtro) ? "" : "none";

    });

});

</script>

<?php include("../includes/footer.php"); ?>