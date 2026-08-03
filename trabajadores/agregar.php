<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<h2 class="mb-4">Nuevo Trabajador</h2>

<div class="card">
    <div class="card-body">

        <form action="guardar.php" method="POST">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label>RUT</label>
                    <input type="text" name="rut" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Cargo</label>
                    <input type="text" name="cargo" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Nombres</label>
                    <input type="text" name="nombres" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Apellidos</label>
                    <input type="text" name="apellidos" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Teléfono</label>
                    <input type="text" name="telefono" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Correo</label>
                    <input type="email" name="correo" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Estado</label>
                    <select name="estado" class="form-control">
                        <option value="Activo">Activo</option>
                        <option value="Inactivo">Inactivo</option>
                    </select>
                </div>

            </div>

            <button type="submit" class="btn btn-success">
                Guardar
            </button>

            <a href="index.php" class="btn btn-secondary">
                Cancelar
            </a>

        </form>

    </div>
</div>

<?php include("../includes/footer.php"); ?>