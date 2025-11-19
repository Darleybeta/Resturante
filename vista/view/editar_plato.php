<?php
require_once __DIR__ . "/../../controlador/platocontroller.php";

$controller = new platocontroller();

// Validar que venga el parametro id
if (!isset($_GET['id'])) {
    header("Location: plato.php");
    exit;
}

$id = $_GET['id'];
$plato = $controller->verPlato($id);

if (!$plato) {
    echo "<p style='text-align:center; color:red;'> Plato no encontrado.</p>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Plato</title>
    <link rel="stylesheet" href="../CSS/editar.css">
</head>
<body>
    <h1>Editar Plato</h1>

    <form action="../../controlador/platocontroller.php?accion=actualizar" method="POST" enctype="multipart/form-data">
        <!-- Campo oculto para el ID -->
        <input type="hidden" name="id" value="<?= htmlspecialchars($plato['id_plato']) ?>">

        <label for="nombre">Nombre del plato:</label>
        <input type="text" name="nombre" id="nombre" value="<?= htmlspecialchars($plato['nombre']) ?>" required>

        <label for="precio">Precio:</label>
        <input type="number" name="precio" id="precio" value="<?= htmlspecialchars($plato['precio']) ?>" required step="0.01">

        <label>Imagen actual:</label><br>
        <?php if (!empty($plato['foto_url'])): ?>
            <img src="../<?= htmlspecialchars($plato['foto_url']) ?>" width="150" style="border-radius:8px; margin-bottom:10px;">
        <?php else: ?>
            <p>(Sin imagen)</p>
        <?php endif; ?>

        <label for="foto_url">Subir nueva imagen :</label>
        <input type="file" name="foto_url" id="foto_url" accept="image/*">

        <button type="submit">Actualizar Plato</button>
        <a href="plato.php" class="button" style="margin-left:10px;">Volver</a>
    </form>
</body>
</html>
