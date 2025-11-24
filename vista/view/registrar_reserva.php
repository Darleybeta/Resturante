<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Reserva</title>
        <link rel="stylesheet" href="../css/Rreserva.css">
</head>
<body>

<h2>Registrar nueva reserva</h2>


<form method="POST" action="../../controlador/ReservaController.php?accion=registrar">



    <label>Cliente (ID):</label>
    <input type="number" name="id_cliente" required>

    <label>Fecha de Reserva:</label>
    <input type="date" name="fecha_reserva" required>

    <label>Hora de Reserva:</label>
    <input type="time" name="hora_reserva" required>

    <label>Número de personas:</label>
    <input type="number" name="numero_personas" required>

    <button type="submit">Guardar Reserva</button>
</form>

</body>
</html>
