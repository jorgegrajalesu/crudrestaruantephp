<?php include("includes/db.php"); ?>
<?php include("includes/header.php"); ?>

<h2>Reserva tu mesa</h2>

<form method="post">
    <input type="text" name="nombre" placeholder="Nombre" required><br>
    <input type="email" name="email" placeholder="Correo" required><br>
    <input type="text" name="telefono" placeholder="Teléfono" required><br>
    <input type="date" name="fecha" required><br>
    <input type="time" name="hora" required><br>
    <input type="number" name="personas" placeholder="Número de personas" required><br>
    <button type="submit" name="reservar">Reservar</button>
</form>

<?php
if(isset($_POST['reservar'])){
    $sql = "INSERT INTO reservas (nombre, email, telefono, fecha, hora, personas)
            VALUES ('{$_POST['nombre']}', '{$_POST['email']}', '{$_POST['telefono']}',
            '{$_POST['fecha']}', '{$_POST['hora']}', '{$_POST['personas']}')";
    if($conn->query($sql)){
        echo "<p>✅ Reserva realizada con éxito</p>";
    } else {
        echo "<p>❌ Error: ".$conn->error."</p>";
    }
}
?>
