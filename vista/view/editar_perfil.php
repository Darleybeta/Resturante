<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
$usuario = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Perfil</title>

        <link rel="stylesheet" href="../CSS/styles.css">
        <link rel="stylesheet" href="../CSS/link.css">
</head>
<body>
<div class="container">
    <h2>Editar Perfil</h2>
    <form action="../../controlador/UsuarioController.php?action=editar" method="POST" class="formulario">
        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?= htmlspecialchars($usuario['nombre'] ?? '') ?>" required>

        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($usuario['email'] ?? '') ?>" required>

        <label>Teléfono:</label>
        <input type="text" name="telefono" value="<?= htmlspecialchars($usuario['telefono'] ?? '') ?>" required>

        <label>Contraseña nueva (opcional):</label>
        <input type="password" name="password" placeholder="Dejar en blanco si no cambia">

        <input type="submit" value="Guardar cambios">
        <br><br>
        <a class="link"  href="perfil_usuario.php">Cancelar</a>
    </form>
</div>
</body>
</html>
