<?php include("includes/db.php"); ?>
<?php include("includes/header.php"); ?>

<h2>Menú</h2>
<div class="menu">
<?php
$sql = "SELECT * FROM productos";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()){
    echo "<div class='plato'>";
    echo "<img src='assets/images/".$row['imagen']."' width='150'><br>";
    echo "<h3>".$row['nombre']."</h3>";
    echo "<p>".$row['descripcion']."</p>";
    echo "<b>$".$row['precio']."</b>";
    echo "</div>";
}
?>
</div>
