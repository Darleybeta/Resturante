<?php
require_once __DIR__ . '/../../modelo/pedido.php';

$pedidoObj = new Pedido();
$datos = $pedidoObj->listarPedidos();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Pedidos</title>
    <link rel="stylesheet" href="../css/pedido.css">
    <link rel="stylesheet" href="../CSS/link.css">
</head>
<body>

<h1>Pedidos</h1>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Plato</th>
            <th>Cantidad</th>
            <th>Total</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($datos)): ?>
            <?php foreach ($datos as $pedido): ?>
                <tr>
                    <td><?= htmlspecialchars($pedido['id_pedido']); ?></td>
                    <td><?= htmlspecialchars($pedido['cliente']); ?></td>
                    <td><?= htmlspecialchars($pedido['plato']); ?></td>
                    <td><?= htmlspecialchars($pedido['cantidad']); ?></td>
                    <td><?= htmlspecialchars($pedido['total']); ?></td>
                    <td>
                        <a class="link"  href="ver_pedido.php?id=<?= $pedido['id_pedido']; ?>" class="btn btn-ver">Ver</a>
                        <a class="link"  href="../../controlador/PedidoController.php?accion=eliminar&id=<?= $pedido['id_pedido']; ?>" 
                           class="btn btn-eliminar"
                           onclick="return confirm('¿Estás seguro que quieres eliminar este pedido?');">
                           Eliminar
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6">No hay pedidos</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<a href="registrar_pedido.php" class="btn btn-registrar">Registrar nuevo pedido</a>

</body>
</html>
