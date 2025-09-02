<?php
session_start();
include("../includes/db.php");

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $sql = "SELECT * FROM usuarios WHERE email='$email'";
    $res = $conn->query($sql);

    if($res->num_rows > 0){
        $user = $res->fetch_assoc();
        if(password_verify($pass, $user['password'])){
            $_SESSION['usuario'] = $user['nombre'];
            header("Location: dashboard.php");
            exit;
        } else {
            echo "<p>❌ Contraseña incorrecta</p>";
        }
    } else {
        echo "<p>❌ Usuario no encontrado</p>";
    }
}
?>

<form method="post">
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Contraseña" required><br>
    <button type="submit" name="login">Entrar</button>
    <a href="registro.php" class="btn btn-link">Registrarse</a>
</form>
