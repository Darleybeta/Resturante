<h2>Registrar Pedido</h2>
<link rel="stylesheet" href="../css/pedido.css">
<link rel="stylesheet" href="../CSS/link.css">
 <link rel="stylesheet" href="../CSS/styles.css">
<form action="../../controlador/PedidoController.php?accion=registrar" method="POST">

    <label>Cliente (ID):</label>
    <input type="number" name="id_cliente" min="1" required><br><br>

    <label>Plato (ID):</label>
    <input type="number" name="id_plato" min="1" required><br><br>

    <label>Cantidad:</label>
    <input type="number" name="cantidad" min="1" required><br><br>

    <label>Total:</label>
    <input type="number" name="total" min="1" step="0.01" required><br><br>

    <button type="submit">Guardar</button>
</form>

<br>
<a class="link"  href="perfil_usuario.php">Volver </a>
