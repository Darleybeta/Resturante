<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <link rel="stylesheet" href="../CSS/styles.css">
</head>
<body>
<form action="../../controlador/UsuarioController.php?action=registrar" method="POST">
    <h2>Registro de Usuario</h2>
    <h4>nombre</h4>
    <input type="text" name="nombre" placeholder="Nombre completo" required>
    <h4>email</h4>
    <input type="email" name="email" placeholder="Correo electrónico" required>
    <h4>contraseña</h4>
    <input type="password" name="password" placeholder="Contraseña" required>
    <h4>telefono</h4>
    <input type="text" name="telefono" placeholder="Teléfono (opcional)">
    <button type="submit">Registrarse</button>
    <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesion</a></p>
</form>


</body>
</html>
