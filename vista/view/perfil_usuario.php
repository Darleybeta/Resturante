<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Perfil del Usuario</title>
    <link rel="stylesheet" href="../CSS/perfil.css">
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
    <h2>Perfil de <?= htmlspecialchars($usuario['nombre']) ?></h2>
    <p><strong>Email:</strong> <?= htmlspecialchars($usuario['email']) ?></p>
    <a href="registrar_reserva.php">reservar mesa</a> |
    <a href="editar_perfil.php">Editar perfil</a> |
    <a href="../HTML/menu.html">Menu</a> |
    <a href="ReservaController.php">Mis reservas</a> |
    <a href="pedidos.php">Mis pedidos</a>
    <a class="logout" href="../../controlador/usuariocontroller.php?action=logout">Cerrar sesión</a>
</div>
</body>
</html>
