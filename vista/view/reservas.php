<?php
require_once "../../modelo/reservas.php";

$reservasObj = new Reservas();
$datos = $reservasObj->listarReservas();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Reservas</title>
    <link rel="stylesheet" href="../css/estilos_reservas.css">
</head>
<body>

<h1>Reservas</h1>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Fecha</th>
            <th>Hora</th>
            <th>Personas</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($datos)): ?>
            <?php foreach ($datos as $reserva): ?>
                <tr>
                    <td><?= htmlspecialchars($reserva['id_reserva']); ?></td>
                    <td><?= htmlspecialchars($reserva['cliente']); ?></td>
                    <td><?= htmlspecialchars($reserva['fecha_reserva']); ?></td>
                    <td><?= htmlspecialchars($reserva['hora_reserva']); ?></td>
                    <td><?= htmlspecialchars($reserva['numero_personas']); ?></td>
                    <td>
                        <a href="ver_reserva.php?id=<?= $reserva['id_reserva']; ?>" class="btn btn-ver">Ver</a>
                        <a href="?accion=eliminar&id=<?= $reserva['id_reserva']; ?>" class="btn btn-eliminar">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6">No hay reservas</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<a href="registrar_reserva.php" class="btn btn-registrar">Registrar nueva reserva</a>

</body>
</html>
