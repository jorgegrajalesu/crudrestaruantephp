<?php include("includes/header.php"); ?>

<h2>Contáctanos</h2>
<p>📍 Dirección: Calle Falsa 123</p>
<p>📞 Teléfono: +57 300 000 0000</p>
<p>✉️ Email: contacto@restaurante.com</p>

<form method="post">
    <input type="text" name="nombre" placeholder="Tu nombre" required><br>
    <input type="email" name="email" placeholder="Tu correo" required><br>
    <textarea name="mensaje" placeholder="Escribe tu mensaje..." required></textarea><br>
    <button type="submit" name="enviar">Enviar</button>
</form>

<?php
if(isset($_POST['enviar'])){
    echo "<p>✅ Gracias {$_POST['nombre']}, hemos recibido tu mensaje.</p>";
}
?>
