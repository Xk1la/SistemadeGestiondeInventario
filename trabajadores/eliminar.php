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

// Iniciar transacción
$conexion->begin_transaction();

try {

    // Eliminar las asignaciones del trabajador
    $conexion->query("DELETE FROM asignaciones WHERE id_trabajador = $id");

    // Eliminar el trabajador
    $conexion->query("DELETE FROM trabajadores WHERE id_trabajador = $id");

    // Confirmar cambios
    $conexion->commit();

    header("Location: index.php");
    exit();

} catch (Exception $e) {

    // Deshacer cambios si ocurre un error
    $conexion->rollback();

    echo "<script>
            alert('No se pudo eliminar el trabajador.');
            window.location='index.php';
          </script>";
}
?>
