<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

require_once("../config/conexion.php");

header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=Reporte_Entradas.xls");

echo "\xEF\xBB\xBF";

echo "<table border='1'>";

echo "<tr style='background:#198754;color:white;font-weight:bold;'>
<th>Fecha</th>
<th>Producto</th>
<th>Proveedor</th>
<th>Cantidad</th>
<th>Observación</th>
</tr>";

$sql="SELECT
e.*,
p.nombre producto,
pr.nombre proveedor
FROM entradas e
INNER JOIN productos p ON e.id_producto=p.id_producto
INNER JOIN proveedores pr ON e.id_proveedor=pr.id_proveedor
ORDER BY e.fecha DESC";

$resultado=$conexion->query($sql);

while($fila=$resultado->fetch_assoc()){

echo "<tr>";

echo "<td>".date('d/m/Y H:i',strtotime($fila['fecha']))."</td>";
echo "<td>".$fila['producto']."</td>";
echo "<td>".$fila['proveedor']."</td>";
echo "<td>".$fila['cantidad']."</td>";
echo "<td>".$fila['observacion']."</td>";

echo "</tr>";

}

echo "</table>";
?>