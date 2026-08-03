<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<h2 class="mb-4">Nuevo Producto</h2>

<div class="card">
    <div class="card-body">

        <form action="guardar.php" method="POST">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label>Código</label>
                    <input type="text" name="codigo" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Nombre</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>

                <div class="col-md-12 mb-3">
                    <label>Descripción</label>
                    <textarea name="descripcion" class="form-control"></textarea>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Categoría</label>
                    <input type="text" name="categoria" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Stock Inicial</label>
                    <input type="number" name="stock" class="form-control" value="0">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Stock Mínimo</label>
                    <input type="number" name="stock_minimo" class="form-control" value="0">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Unidad</label>
                    <input type="text" name="unidad" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Ubicación</label>
                    <input type="text" name="ubicacion" class="form-control">
                </div>

            </div>

            <button class="btn btn-success">
                Guardar Producto
            </button>

            <a href="index.php" class="btn btn-secondary">
                Cancelar
            </a>

        </form>

    </div>
</div>

<?php include("../includes/footer.php"); ?>