<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

require_once("../config/conexion.php");

header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=Reporte_Mermas.xls");

echo "\xEF\xBB\xBF";

echo "<table border='1'>";

echo "<tr style='background:#198754;color:white;font-weight:bold;'>
<th>Fecha</th>
<th>Producto</th>
<th>Cantidad</th>
<th>Motivo</th>
<th>Observación</th>
</tr>";

$sql="SELECT
m.*,
p.nombre producto
FROM mermas m
INNER JOIN productos p ON m.id_producto=p.id_producto
ORDER BY m.fecha DESC";

$resultado=$conexion->query($sql);

while($fila=$resultado->fetch_assoc()){

echo "<tr>";

echo "<td>".date('d/m/Y H:i',strtotime($fila['fecha']))."</td>";
echo "<td>".$fila['producto']."</td>";
echo "<td>".$fila['cantidad']."</td>";
echo "<td>".$fila['motivo']."</td>";
echo "<td>".$fila['observacion']."</td>";

echo "</tr>";

}

echo "</table>";
?>