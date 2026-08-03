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

    // Eliminar registros relacionados
    $conexion->query("DELETE FROM asignaciones WHERE id_producto = $id");
    $conexion->query("DELETE FROM entradas WHERE id_producto = $id");
    $conexion->query("DELETE FROM mermas WHERE id_producto = $id");

    // Eliminar producto
    $conexion->query("DELETE FROM productos WHERE id_producto = $id");

    $conexion->commit();

    header("Location: index.php");
    exit();

} catch (Exception $e) {

    $conexion->rollback();

    die("Error: " . $e->getMessage());

}
?>