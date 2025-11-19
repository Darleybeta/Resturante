<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reservas</title>
    <link rel="stylesheet" href="../css/reserva.css">
</head>
<body>

<h2>Listado de Reservas</h2>

<table border="1">
    <thead>
        <tr>
            <th>ID Reserva</th>
            <th>Cliente</th>
            <th>Fecha</th>
            <th>Hora</th>
            <th>Número Personas</th>
        </tr>
    </thead>
    <tbody>

        <?php if(!empty($datos)) { ?>
            <?php foreach ($datos as $fila) { ?>
                <tr>
                    <td><?= $fila["id_reserva"] ?></td>
                    <td><?= $fila["cliente"] ?></td>
                    <td><?= $fila["fecha_reserva"] ?></td>
                    <td><?= $fila["hora_reserva"] ?></td>
                    <td><?= $fila["numero_personas"] ?></td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="5">No existen reservas registradas.</td>
            </tr>
        <?php } ?>

    </tbody>
</table>

</body>
</html>
