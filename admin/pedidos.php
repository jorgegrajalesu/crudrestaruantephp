<?php
session_start();
if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit;
}
include("../includes/db.php");
?>

<h1>Gestión de Pedidos</h1>
<a href="dashboard.php">⬅ Volver</a>
<hr>

<table  cellpadding="5">
<tr>
    <th>ID</th><th>Cliente</th><th>Dirección</th><th>Teléfono</th><th>Total</th><th>Fecha</th><th>Acciones</th>
</tr>
<?php
$res = $conn->query("SELECT * FROM pedidos ORDER BY fecha DESC");
while($row = $res->fetch_assoc()){
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['nombre_cliente']}</td>
            <td>{$row['direccion']}</td>
            <td>{$row['telefono']}</td>
            <td>\${$row['total']}</td>
            <td>{$row['fecha']}</td>
            <td><a href='?eliminar={$row['id']}'>🗑 Eliminar</a></td>
        </tr>";
}
?>

<?php
if(isset($_GET['eliminar'])){
    $id = $_GET['eliminar'];
    $conn->query("DELETE FROM pedidos WHERE id=$id");
    echo "<p>✅ Pedido eliminado</p>";
}
?>
</table>
