<?php
require_once "../../modelo/reservas.php";

if (!isset($_GET['id'])) {
    echo "ID de reserva no proporcionado.";
    exit();
}

$reserva_id = $_GET['id'];
$reservas = new Reservas();
$datos = $reservas->obtenerPorId($reserva_id);

if (!$datos) {
    echo "Reserva no encontrada.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalles de la Reserva</title>
    <link rel="stylesheet" href="../CSS/estilos6.css">
    <link rel="stylesheet" href="../CSS/styles.css">
    
</head>
<body>
    <h1>Detalles de la Reserva</h1>
    <div class="detalle-reserva">
    <p><strong>ID Reserva:</strong> <?= htmlspecialchars($datos['id_reserva']); ?></p>
    <p><strong>Cliente:</strong> <?= htmlspecialchars($datos['cliente']); ?></p>
    <p><strong>ID Cliente:</strong> <?= htmlspecialchars($datos['id_cliente']); ?></p>
    <p><strong>Fecha:</strong> <?= htmlspecialchars($datos['fecha_reserva']); ?></p>
    <p><strong>Hora:</strong> <?= htmlspecialchars($datos['hora_reserva']); ?></p>
    <p><strong>Número de personas:</strong> <?= htmlspecialchars($datos['numero_personas']); ?></p>
    <a href="./perfil_usuario.php" class="btn-volver">Volver</a>
</div>

</body>
</html>
