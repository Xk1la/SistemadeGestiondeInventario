<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

require_once("../config/conexion.php");

header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=Reporte_Productos.xls");

echo "\xEF\xBB\xBF";

echo "<table border='1'>";

echo "<tr style='background:#198754;color:white;font-weight:bold;'>
<th>Código</th>
<th>Nombre</th>
<th>Categoría</th>
<th>Unidad</th>
<th>Stock</th>
</tr>";

$sql = "SELECT * FROM productos ORDER BY nombre";
$resultado = $conexion->query($sql);

while($fila = $resultado->fetch_assoc()){

    echo "<tr>";

    echo "<td>".$fila['codigo']."</td>";
    echo "<td>".$fila['nombre']."</td>";
    echo "<td>".$fila['categoria']."</td>";
    echo "<td>".$fila['unidad_medida']."</td>";
    echo "<td>".$fila['stock']."</td>";

    echo "</tr>";
}

echo "</table>";
?>