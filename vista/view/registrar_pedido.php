    <link rel="stylesheet" href="../css/Rpedido.css">
<h2>Registrar Pedido</h2>

<form action="../../controlador/PedidoController.php?accion=registrar" method="POST">

<label>Cliente:</label>
<input type="number" name="id_cliente" required><br><br>

<label>Plato:</label>
<input type="number" name="id_plato" required><br><br>

<label>Cantidad:</label>
<input type="number" name="cantidad" required><br><br>

<label>Total (Calculado manual):</label>
<input type="number" step="0.01" name="total" required><br><br>

<button type="submit">Guardar</button>
</form>
