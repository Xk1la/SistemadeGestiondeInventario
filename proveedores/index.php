<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

require_once("../config/conexion.php");

include("../includes/header.php");
include("../includes/sidebar.php");
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Gestión de Proveedores</h2>

    <a href="agregar.php" class="btn btn-success">
        + Nuevo Proveedor
    </a>
</div>

<div class="row mb-3">
    <div class="col-md-4">
        <input type="text" id="buscarProveedor" class="form-control" placeholder="🔍 Buscar proveedor...">
    </div>
</div>

<div class="card">
    <div class="card-body">

        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Nombre</th>
                    <th>RUT</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                    <th>Dirección</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

<?php

$sql = "SELECT * FROM proveedores ORDER BY id_proveedor DESC";
$resultado = $conexion->query($sql);

if($resultado->num_rows > 0){

    while($fila = $resultado->fetch_assoc()){

?>

<tr>

    <td><?= $fila['nombre']; ?></td>
    <td><?= $fila['rut']; ?></td>
    <td><?= $fila['telefono']; ?></td>
    <td><?= $fila['correo']; ?></td>
    <td><?= $fila['direccion']; ?></td>

    <td>

        <a href="editar.php?id=<?= $fila['id_proveedor']; ?>" class="btn btn-warning btn-sm">
            ✏️
        </a>

        <a href="#" class="btn btn-danger btn-sm"
        onclick="eliminarProveedor(<?= $fila['id_proveedor']; ?>)">
            🗑️
        </a>

    </td>

</tr>

<?php

    }

}else{

?>

<tr>
    <td colspan="6" class="text-center">
        No existen proveedores registrados.
    </td>
</tr>

<?php } ?>

            </tbody>

        </table>

    </div>
</div>

<script>

document.getElementById("buscarProveedor").addEventListener("keyup", function(){

    let filtro = this.value.toLowerCase();

    let filas = document.querySelectorAll("tbody tr");

    filas.forEach(function(fila){

        let texto = fila.innerText.toLowerCase();

        fila.style.display = texto.includes(filtro) ? "" : "none";

    });

});

function eliminarProveedor(id){

    Swal.fire({
        title: '¿Eliminar proveedor?',
        text: 'Esta acción no se puede deshacer.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result)=>{

        if(result.isConfirmed){

            window.location.href="eliminar.php?id="+id;

        }

    });

}

</script>

<?php include("../includes/footer.php"); ?>