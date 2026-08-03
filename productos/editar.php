<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

require_once("../config/conexion.php");

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);

$sql = "SELECT * FROM productos WHERE id_producto = $id";
$resultado = $conexion->query($sql);

if ($resultado->num_rows == 0) {
    header("Location: index.php");
    exit();
}

$producto = $resultado->fetch_assoc();

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<h2 class="mb-4">Editar Producto</h2>

<div class="card">
    <div class="card-body">

        <form action="actualizar.php" method="POST">

            <input type="hidden" name="id_producto" value="<?= $producto['id_producto']; ?>">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label>Código</label>
                    <input type="text" class="form-control" name="codigo"
                        value="<?= $producto['codigo']; ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Nombre</label>
                    <input type="text" class="form-control" name="nombre"
                        value="<?= $producto['nombre']; ?>" required>
                </div>

                <div class="col-md-12 mb-3">
                    <label>Descripción</label>
                    <textarea class="form-control" name="descripcion" rows="3"><?= $producto['descripcion']; ?></textarea>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Categoría</label>
                    <input type="text" class="form-control" name="categoria"
                        value="<?= $producto['categoria']; ?>" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Stock</label>
                    <input type="number" class="form-control" name="stock"
                        value="<?= $producto['stock']; ?>" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Stock Mínimo</label>
                    <input type="number" class="form-control" name="stock_minimo"
                        value="<?= $producto['stock_minimo']; ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Unidad</label>
                    <input type="text" class="form-control" name="unidad_medida"
                        value="<?= $producto['unidad_medida']; ?>" required>
                </div>

            </div>

            <button type="submit" class="btn btn-primary">
                Guardar Cambios
            </button>

            <a href="index.php" class="btn btn-secondary">
                Cancelar
            </a>

        </form>

    </div>
</div>

<?php include("../includes/footer.php"); ?>