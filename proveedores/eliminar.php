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

$conexion->begin_transaction();

try {

    // Eliminar entradas relacionadas con el proveedor
    $conexion->query("DELETE FROM entradas WHERE id_proveedor = $id");

    // Eliminar proveedor
    $conexion->query("DELETE FROM proveedores WHERE id_proveedor = $id");

    $conexion->commit();

    header("Location: index.php");
    exit();

} catch (Exception $e) {

    $conexion->rollback();

    die("Error: " . $e->getMessage());

}
?>