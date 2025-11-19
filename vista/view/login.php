<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../CSS/Login.css">
</head>
<body>

    <div class="contenedor">

        <h1 id="Titulo">Santandenos</h1>

        <form action="../../controlador/UsuarioController.php?action=login" method="POST" class="formulario">
            <h2>Inicia sesión</h2>
            
            <label for="correo">Correo</label>
            <input type="email" name="email" id="correo" class="box" required>

            <label for="password">Contraseña</label>
            <input type="password" name="password" id="password" class="box" required>

            <input type="submit" value="Enviar" id="enviar">
        </form>

    </div>

</body>
</html>
