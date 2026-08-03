<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<h2 class="mb-4">Reportes</h2>

<div class="row">

<div class="col-md-3 mb-4">

<div class="card shadow">

<div class="card-body text-center">

<h5>📦 Productos</h5>

<a href="productos.php" class="btn btn-primary w-100 mt-3">

Ver Reporte

</a>

</div>

</div>

</div>

<div class="col-md-3 mb-4">

<div class="card shadow">

<div class="card-body text-center">

<h5>📥 Entradas</h5>

<a href="entradas.php" class="btn btn-success w-100 mt-3">

Ver Reporte

</a>

</div>

</div>

</div>

<div class="col-md-3 mb-4">

<div class="card shadow">

<div class="card-body text-center">

<h5>📤 Asignaciones</h5>

<a href="asignaciones.php" class="btn btn-warning w-100 mt-3">

Ver Reporte

</a>

</div>

</div>

</div>

<div class="col-md-3 mb-4">

<div class="card shadow">

<div class="card-body text-center">

<h5>🗑️ Mermas</h5>

<a href="mermas.php" class="btn btn-danger w-100 mt-3">

Ver Reporte

</a>

</div>

</div>

</div>

</div>

<?php include("../includes/footer.php"); ?>