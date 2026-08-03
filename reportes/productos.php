<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

require_once("../config/conexion.php");

include("../includes/header.php");
include("../includes/sidebar.php");

// Total de productos
$sql = "SELECT COUNT(*) AS total FROM productos";
$resultado = $conexion->query($sql);
$total = $resultado->fetch_assoc()['total'];
?>

<div class="d-flex justify-content-between align-items-center mb-3">

    <h2>Reporte de Productos</h2>

   <div class="d-flex gap-2" id="botonesReporte">

        <a href="excel_productos.php" class="btn btn-success">
            📊 Excel
        </a>

       

        <button class="btn btn-primary" onclick="window.print()">
            🖨️ Imprimir
        </button>

    </div>

</div>

<div class="card mb-3">
    <div class="card-body">

        <h5>Total de productos:
            <strong><?= $total; ?></strong>
        </h5>

        <div class="row mt-3 no-print">
            <div class="col-md-4">
                <input
                    type="text"
                    id="buscarProducto"
                    class="form-control"
                    placeholder="🔍 Buscar producto...">
            </div>
        </div>

    </div>
</div>

<div class="card">
    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead class="table-dark">
                <tr>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th>Unidad</th>
                    <th>Stock</th>
                </tr>
            </thead>

            <tbody>

            <?php

            $sql = "SELECT * FROM productos ORDER BY nombre";
            $resultado = $conexion->query($sql);

            while($fila = $resultado->fetch_assoc()){

            ?>

                <tr>

                    <td><?= $fila['codigo']; ?></td>
                    <td><?= $fila['nombre']; ?></td>
                    <td><?= $fila['categoria']; ?></td>
                    <td><?= $fila['unidad_medida']; ?></td>
                    <td><?= $fila['stock']; ?></td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>
</div>

<script>

document.getElementById("buscarProducto").addEventListener("keyup", function(){

    let filtro = this.value.toLowerCase();

    let filas = document.querySelectorAll("tbody tr");

    filas.forEach(function(fila){

        let texto = fila.innerText.toLowerCase();

        fila.style.display = texto.includes(filtro) ? "" : "none";

    });

});

</script>

<?php include("../includes/footer.php"); ?>