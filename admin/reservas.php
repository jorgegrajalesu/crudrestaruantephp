<?php
session_start();
if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit;
}
include("../includes/db.php");
?>

<h1>Gestión de Reservas</h1>
<a href="dashboard.php">⬅ Volver</a>
<hr>

<table  cellpadding="5">
<tr>
    <th>ID</th><th>Nombre</th><th>Email</th><th>Teléfono</th><th>Fecha</th><th>Hora</th><th>Personas</th><th>Acciones</th>
</tr>
<?php
$res = $conn->query("SELECT * FROM reservas ORDER BY fecha DESC");
while($row = $res->fetch_assoc()){
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['nombre']}</td>
            <td>{$row['email']}</td>
            <td>{$row['telefono']}</td>
            <td>{$row['fecha']}</td>
            <td>{$row['hora']}</td>
            <td>{$row['personas']}</td>
            <td><a href='?eliminar={$row['id']}'>🗑 Eliminar</a></td>
        </tr>";
}
?>

<?php
if(isset($_GET['eliminar'])){
    $id = $_GET['eliminar'];
    $conn->query("DELETE FROM reservas WHERE id=$id");
    echo "<p>✅ Reserva eliminada</p>";
}
?>
</table>
