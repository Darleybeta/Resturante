<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Perfil del Usuario</title>
    <link rel="stylesheet" href="../CSS/perfil.css">
    <link rel="stylesheet" href="../CSS/link.css">
</head>
<body>
<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
$usuario = $_SESSION['usuario'];
?>
<div class="container">
    <h2>Perfil de <?= $_SESSION['usuario']['nombre_usuario'] ?>
</h2>
    <p><strong>Email:</strong> <?= htmlspecialchars($usuario['email']) ?></p>
    <a class="link" href="registrar_reserva.php">reservar mesa</a> 
    <a class="link" href="editar_perfil.php">Editar perfil</a> 
    <a class="link" href="../HTML/menu.html">Menu</a> 
    <a class="link" href="./registrar_pedido.php">Hacer un pedido</a>
    <a class="link" class="logout" href="../../controlador/usuariocontroller.php?action=logout">Cerrar sesión</a>
</div>
</body>
</html>
