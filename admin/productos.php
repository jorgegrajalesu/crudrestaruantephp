<?php
session_start();
if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit;
}
include("../includes/db.php");
?>

<h1>Gestión de Productos</h1>
<a href="dashboard.php">⬅ Volver</a>
<hr>

<!-- Formulario agregar producto -->
<h2>Agregar Producto</h2>
<form method="post" enctype="multipart/form-data">
    <input type="text" name="nombre" placeholder="Nombre" required><br>
    <textarea name="descripcion" placeholder="Descripción" required></textarea><br>
    <input type="number" step="0.01" name="precio" placeholder="Precio" required><br>
    <input type="file" name="imagen" placeholder="Nombre de imagen (ej: plato.jpg)" required><br>
    <button type="submit" name="agregar">Agregar</button>
</form>

<?php
# Crear
 
if(isset($_POST['agregar'])){
    $sql = "INSERT INTO productos (nombre, descripcion, precio, imagen)
            VALUES ('{$_POST['nombre']}', '{$_POST['descripcion']}', '{$_POST['precio']}', '{$_POST['imagen']}')";
    if($conn->query($sql)){
        echo "<p>✅ Producto agregado</p>";
    } else {
        echo "<p>❌ Error: ".$conn->error."</p>";
    }
}

# Eliminar
if(isset($_GET['eliminar'])){
    $id = $_GET['eliminar'];
    $conn->query("DELETE FROM productos WHERE id=$id");
    echo "<p>✅ Producto eliminado</p>";
}

# Editar
if(isset($_POST['editar'])){
    $id = $_POST['id'];
    $sql = "UPDATE productos SET 
            nombre='{$_POST['nombre']}', 
            descripcion='{$_POST['descripcion']}', 
            precio='{$_POST['precio']}', 
            imagen='{$_POST['imagen']}'
            WHERE id=$id";
    $conn->query($sql);
    echo "<p>✅ Producto actualizado</p>";
}
?>

<!-- Listar productos -->
<h2>Lista de Productos</h2>
<table  cellpadding="5">
<tr>
    <th>ID</th><th>Nombre</th><th>Descripción</th><th>Precio</th><th>Imagen</th><th>Acciones</th>
</tr>
<?php
$res = $conn->query("SELECT * FROM productos");
while($row = $res->fetch_assoc()){
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['nombre']}</td>
            <td>{$row['descripcion']}</td>
            <td>\${$row['precio']}</td>
            <td><img src='../assets/images/{$row['imagen']}' width='80'></td>
            <td>
                <a href='?eliminar={$row['id']}'>🗑 Eliminar</a> |
                <a href='productos.php?editarID={$row['id']}'>✏ Editar</a>
            </td>
        </tr>";
}
?>
</table>

<?php
# Mostrar formulario de edición
if(isset($_GET['editarID'])){
    $id = $_GET['editarID'];
    $row = $conn->query("SELECT * FROM productos WHERE id=$id")->fetch_assoc();
?>
    <h2>Editar Producto</h2>
    <form method="post">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        <input type="text" name="nombre" value="<?php echo $row['nombre']; ?>" required><br>
        <textarea name="descripcion"><?php echo $row['descripcion']; ?></textarea><br>
        <input type="number" step="0.01" name="precio" value="<?php echo $row['precio']; ?>" required><br>
        <input type="text" name="imagen" value="<?php echo $row['imagen']; ?>" required><br>
        <button type="submit" name="editar">Actualizar</button>
    </form>
<?php
}
?>
