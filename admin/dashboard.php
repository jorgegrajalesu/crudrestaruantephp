<?php
session_start();
if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit;
}
?>
<h1>Panel de Administración</h1>
<p>Bienvenido <?php echo $_SESSION['usuario']; ?> 👋</p>

<a href="productos.php">Gestionar Menú</a> | 
<a href="reservas.php">Ver Reservas</a> | 
<a href="pedidos.php">Ver Pedidos</a> | 
<a href="logout.php">Salir</a>
