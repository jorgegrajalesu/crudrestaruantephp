<?php include("includes/header.php"); ?>
<?php include("includes/db.php"); ?>

<h2>Haz tu pedido</h2>

<form method="post">
    <input type="text" name="nombre" placeholder="Tu nombre" required><br>
    <input type="text" name="direccion" placeholder="Dirección de entrega" required><br>
    <input type="text" name="telefono" placeholder="Teléfono" required><br>

    <h3>Selecciona tus platos</h3>
    <?php
    $sql = "SELECT * FROM productos";
    $result = $conn->query($sql);

    while($row = $result->fetch_assoc()){
        echo "<input type='checkbox' name='platos[]' value='".$row['id']."'> ".$row['nombre']." ($".$row['precio'].")<br>";
    }
    ?>
    <button type="submit" name="hacerPedido">Hacer Pedido</button>
</form>

<?php
if(isset($_POST['hacerPedido'])){
    $platos = $_POST['platos'];
    $total = 0;

    foreach($platos as $id){
        $sql = "SELECT precio FROM productos WHERE id=$id";
        $res = $conn->query($sql)->fetch_assoc();
        $total += $res['precio'];
    }

    $sql = "INSERT INTO pedidos (nombre_cliente, direccion, telefono, total)
            VALUES ('{$_POST['nombre']}', '{$_POST['direccion']}', '{$_POST['telefono']}', '$total')";
    if($conn->query($sql)){
        echo "<p>✅ Pedido realizado. Total: $".$total."</p>";
    } else {
        echo "<p>❌ Error: ".$conn->error."</p>";
    }
}
?>
