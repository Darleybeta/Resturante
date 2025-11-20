<?php if (!isset($datos)) { $datos = []; } ?>
<link rel="stylesheet" href="../css/pedido.css">

<h2 style="text-align:center;">Listado de Pedidos</h2>

<a href="registrar_pedido.php?accion=registrar">Nuevo Pedido</a>

<table border="1">
    <tr>
        <th>ID Pedido</th>
        <th>Cliente</th>
        <th>Plato</th>
        <th>Cantidad</th>
        <th>Fecha</th>
        <th>Total</th>
    </tr>

    <?php if (!empty($datos)): ?>
        <?php foreach ($datos as $pedido): ?>
            <tr>
                <td><?= $pedido["id_pedido"] ?></td>
                <td><?= $pedido["cliente"] ?></td>
                <td><?= $pedido["plato"] ?></td>
                <td><?= $pedido["cantidad"] ?></td>
                <td><?= $pedido["fecha_pedido"] ?></td>
                <td><?= $pedido["total"] ?></td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="6" style="text-align:center;">No hay pedidos.</td>
        </tr>
    <?php endif; ?>
</table>
