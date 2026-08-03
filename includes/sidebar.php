<?php
$rol = strtolower(trim($_SESSION['rol']));
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container-fluid">

        <a class="navbar-brand fw-bold" href="../dashboard/">
            📦 Inventario
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link" href="../dashboard/">
                        📊 Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="../productos/">
                        📦 Productos
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="../trabajadores/">
                        👷 Trabajadores
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="../proveedores/">
                        🚚 Proveedores
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="../entradas/">
                        📥 Entradas
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="../asignaciones/">
                        📤 Asignaciones
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="../mermas/">
                        🗑️ Mermas
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="../reportes/">
                        📑 Reportes
                    </a>
                </li>

            </ul>

            <span class="text-white me-3">
                 <strong><?= $_SESSION['nombre']; ?></strong>

                <span class="badge bg-primary ms-2">
                    Administrador
                </span>
            </span>

            <a href="../logout.php" class="btn btn-danger">
                 Cerrar sesión
            </a>

        </div>

    </div>

</nav>

<div class="container mt-4">