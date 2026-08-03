<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

require_once("../config/conexion.php");

header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=Reporte_Asignaciones.xls");

echo "\xEF\xBB\xBF";

echo "<table border='1'>";

echo "<tr style='background:#198754;color:white;font-weight:bold;'>
<th>Fecha</th>
<th>Producto</th>
<th>Trabajador</th>
<th>Cantidad</th>
<th>Observación</th>
</tr>";

$sql="SELECT
a.*,
p.nombre producto,
CONCAT(t.nombres,' ',t.apellidos) trabajador
FROM asignaciones a
INNER JOIN productos p ON a.id_producto=p.id_producto
INNER JOIN trabajadores t ON a.id_trabajador=t.id_trabajador
ORDER BY a.fecha DESC";

$resultado=$conexion->query($sql);

while($fila=$resultado->fetch_assoc()){

echo "<tr>";

echo "<td>".date('d/m/Y H:i',strtotime($fila['fecha']))."</td>";
echo "<td>".$fila['producto']."</td>";
echo "<td>".$fila['trabajador']."</td>";
echo "<td>".$fila['cantidad']."</td>";
echo "<td>".$fila['observacion']."</td>";

echo "</tr>";

}

echo "</table>";
?>s