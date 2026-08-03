<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

require_once("../config/conexion.php");

include("../includes/header.php");
include("../includes/sidebar.php");


// Productos
$resultado = $conexion->query("SELECT COUNT(*) total FROM productos");
$totalProductos = $resultado->fetch_assoc()['total'];

// Trabajadores
$resultado = $conexion->query("SELECT COUNT(*) total FROM trabajadores");
$totalTrabajadores = $resultado->fetch_assoc()['total'];

// Proveedores
$resultado = $conexion->query("SELECT COUNT(*) total FROM proveedores");
$totalProveedores = $resultado->fetch_assoc()['total'];

// Entradas
$resultado = $conexion->query("SELECT COUNT(*) total FROM entradas");
$totalEntradas = $resultado->fetch_assoc()['total'];

// Asignaciones
$resultado = $conexion->query("SELECT COUNT(*) total FROM asignaciones");
$totalAsignaciones = $resultado->fetch_assoc()['total'];

// Mermas
$resultado = $conexion->query("SELECT COUNT(*) total FROM mermas");
$totalMermas = $resultado->fetch_assoc()['total'];


// alerrta
$sql = "SELECT nombre, stock, stock_minimo
        FROM productos
        WHERE stock < stock_minimo
        AND estado='Activo'";

$resultadoBajoStock = $conexion->query($sql);
$totalBajoStock = $resultadoBajoStock->num_rows;


$categorias = [];
$totalesCategorias = [];

$sql = "SELECT categoria, COUNT(*) total
        FROM productos
        GROUP BY categoria";

$resultado = $conexion->query($sql);

while($fila = $resultado->fetch_assoc()){

    $categorias[] = $fila['categoria'];
    $totalesCategorias[] = $fila['total'];

}

?>

<div class="container-fluid">

<h2 class="mb-4">📊 Dashboard</h2>

<?php if($totalBajoStock > 0): ?>

<div class="alert alert-danger shadow-sm">

<h5 class="mb-3">⚠ Productos con Bajo Stock</h5>

<ul class="mb-0">

<?php while($producto = $resultadoBajoStock->fetch_assoc()): ?>

<li>
<strong><?= $producto['nombre']; ?></strong>
- Stock: <strong><?= $producto['stock']; ?></strong>
| Mínimo: <strong><?= $producto['stock_minimo']; ?></strong>
</li>

<?php endwhile; ?>

</ul>

</div>

<?php endif; ?>

<div class="row">

<div class="col-md-3 mb-3">
<div class="card shadow-sm">
<div class="card-body text-center">
<h5>📦 Productos</h5>
<h2><?= $totalProductos ?></h2>
</div>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card shadow-sm">
<div class="card-body text-center">
<h5>👷 Trabajadores</h5>
<h2><?= $totalTrabajadores ?></h2>
</div>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card shadow-sm">
<div class="card-body text-center">
<h5>🚚 Proveedores</h5>
<h2><?= $totalProveedores ?></h2>
</div>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card shadow-sm border-danger">
<div class="card-body text-center">
<h5>⚠ Bajo Stock</h5>
<h2 class="text-danger"><?= $totalBajoStock ?></h2>
</div>
</div>
</div>

<div class="col-md-4 mb-3">
<div class="card shadow-sm">
<div class="card-body text-center">
<h5>📥 Entradas</h5>
<h2><?= $totalEntradas ?></h2>
</div>
</div>
</div>

<div class="col-md-4 mb-3">
<div class="card shadow-sm">
<div class="card-body text-center">
<h5>📤 Asignaciones</h5>
<h2><?= $totalAsignaciones ?></h2>
</div>
</div>
</div>

<div class="col-md-4 mb-3">
<div class="card shadow-sm">
<div class="card-body text-center">
<h5>🗑️ Mermas</h5>
<h2><?= $totalMermas ?></h2>
</div>
</div>
</div>

</div>

<div class="row">

<div class="col-lg-8">

<div class="card shadow-sm">

<div class="card-header bg-primary text-white">

<h5 class="mb-0">📊 Productos por categoría</h5>

</div>

<div class="card-body">

<canvas id="graficoCategorias"></canvas>

</div>

</div>

</div>

<div class="col-lg-4">

<div class="card shadow-sm">

<div class="card-header bg-success text-white">

<h5 class="mb-0">📈 Resumen General</h5>

</div>

<div class="card-body">

<table class="table table-bordered">

<tr>
<td>📦 Productos</td>
<td><strong><?= $totalProductos ?></strong></td>
</tr>

<tr>
<td>👷 Trabajadores</td>
<td><strong><?= $totalTrabajadores ?></strong></td>
</tr>

<tr>
<td>🚚 Proveedores</td>
<td><strong><?= $totalProveedores ?></strong></td>
</tr>

<tr>
<td>📥 Entradas</td>
<td><strong><?= $totalEntradas ?></strong></td>
</tr>

<tr>
<td>📤 Asignaciones</td>
<td><strong><?= $totalAsignaciones ?></strong></td>
</tr>

<tr>
<td>🗑️ Mermas</td>
<td><strong><?= $totalMermas ?></strong></td>
</tr>

<tr>
<td>⚠ Bajo Stock</td>
<td><strong><?= $totalBajoStock ?></strong></td>
</tr>

</table>

</div>

</div>

</div>

</div>

</div>

<?php include("../includes/footer.php"); ?>

<script>

document.addEventListener("DOMContentLoaded", function(){

const ctx = document.getElementById("graficoCategorias");

if(ctx){

new Chart(ctx,{

type:'bar',

data:{

labels:<?= json_encode($categorias) ?>,

datasets:[{

label:'Productos',

data:<?= json_encode($totalesCategorias) ?>,

backgroundColor:[
'#0d6efd',
'#198754',
'#ffc107',
'#dc3545',
'#6f42c1',
'#20c997',
'#fd7e14'
],

borderRadius:8

}]

},

options:{

responsive:true,

plugins:{

legend:{
display:false
}

},

scales:{

y:{
beginAtZero:true
}

}

}

});

}

});

</script>