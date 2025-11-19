<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Perfil del Usuario</title>
    <link rel="stylesheet" href="../css/perfi.css">
</head>
<body>
    <div class="perfil-container">
        <h1>Perfil</h1>
        <p class="perfil-bienvenida">
            Bienvenido, <?php echo isset($_SESSION['nombre']) ? ($_SESSION['nombre']) : 'Admin'; ?>
        </p>
        <h2><li class="nav-item"><a class="nav-link" href="../view/editar_plato.php">Gestion de Platos</a></li></h2>
        <h2><li class="nav-item"><a class="nav-link" href="../view/usuarios.php">Gestion de usuarios</a></li></h2>
        <a href="./index.php" class="btn-cerrar-sesion">Cerrar Sesion</a>

    </div>
</body>
</html>
