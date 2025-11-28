<?php
require_once __DIR__ . "/../../controlador/platocontroller.php";
$controller = new platocontroller();
$platos = $controller->listarPlatos();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestion de Platos</title>
    <link rel="stylesheet" href="../CSS/plato.css">
    <link rel="stylesheet" href="../CSS/link.css">
</head>
<body>
    <h1>Gestion de Platos</h1>

    <h2>Agregar nuevo plato</h2>
    <form action="../../controlador/platocontroller.php" method="POST" enctype="multipart/form-data">
        <input type="text" name="nombre" placeholder="Nombre del plato" required>
        <input type="number" name="precio" placeholder="Precio" required step="0.01">
        <input type="file" name="foto_url" accept="image/*">
        <button type="submit">Guardar</button>
    </form>

    <h2>Listado de platos</h2>

    <?php if (empty($platos) || !is_array($platos)): ?>
        <p style="text-align:center;">No hay platos para mostrar.</p>
    <?php else: ?>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Imagen</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($platos as $p): ?>
            <?php
                // Usamos id_plato en lugar de id
                $id = htmlspecialchars($p['id_plato'] ?? '');
                $nombre = htmlspecialchars($p['nombre'] ?? '');
                $precio = htmlspecialchars($p['precio'] ?? '');
                $foto_url = !empty($p['foto_url']) ? htmlspecialchars($p['foto_url']) : null;

                $img_src = $foto_url ? "../" . $foto_url : "../IMG/placeholder.png";
            ?>
        <tr>
            <td><?= $id ?></td>
            <td><?= $nombre ?></td>
            <td><?= $precio ?></td>
            <td>
                <img src="<?= $img_src ?>" width="80" alt="Imagen del plato" onerror="this.src='../IMG/placeholder.png'">
            </td>
            <td>
                <a href="editar_plato.php?id=<?= urlencode($id) ?>">Editar</a> |
                <a href="../../controlador/platocontroller.php?accion=eliminar&id=<?= urlencode($id) ?>" onclick="return confirm('Seguro que deseas eliminar este plato?')">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<a class="link"  href="./usuarios.php">Adminitrar Usuarios</a>
<a class="link"  href="./reservas.php">Adminitrar reservas</a>
<a class="link"  href="./pedidos.php">Adminitrar pedidos</a>

    <?php endif; ?>
</body>
</html>
