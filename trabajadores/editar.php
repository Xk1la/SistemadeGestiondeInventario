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

$sql = "SELECT * FROM trabajadores WHERE id_trabajador = $id";
$resultado = $conexion->query($sql);

if ($resultado->num_rows == 0) {
    header("Location: index.php");
    exit();
}

$trabajador = $resultado->fetch_assoc();

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<h2 class="mb-4">Editar Trabajador</h2>

<div class="card">
    <div class="card-body">

        <form action="actualizar.php" method="POST">

            <input type="hidden" name="id_trabajador" value="<?= $trabajador['id_trabajador']; ?>">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label>RUT</label>
                    <input type="text" name="rut" class="form-control"
                        value="<?= $trabajador['rut']; ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Cargo</label>
                    <input type="text" name="cargo" class="form-control"
                        value="<?= $trabajador['cargo']; ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Nombres</label>
                    <input type="text" name="nombres" class="form-control"
                        value="<?= $trabajador['nombres']; ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Apellidos</label>
                    <input type="text" name="apellidos" class="form-control"
                        value="<?= $trabajador['apellidos']; ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Teléfono</label>
                    <input type="text" name="telefono" class="form-control"
                        value="<?= $trabajador['telefono']; ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Correo</label>
                    <input type="email" name="correo" class="form-control"
                        value="<?= $trabajador['correo']; ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Estado</label>
                    <select name="estado" class="form-control">

                        <option value="Activo" <?= ($trabajador['estado']=="Activo") ? "selected" : ""; ?>>
                            Activo
                        </option>

                        <option value="Inactivo" <?= ($trabajador['estado']=="Inactivo") ? "selected" : ""; ?>>
                            Inactivo
                        </option>

                    </select>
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