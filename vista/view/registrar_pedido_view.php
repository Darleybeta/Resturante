<h2>Registrar Pedido</h2>

<form action="../../controlador/PedidoController.php?accion=registrar" method="POST">
    <label for="id_cliente">Cliente:</label>
    <input type="number" name="id_cliente" id="id_cliente" min="1" required><br><br>

    <label for="id_plato">Plato:</label>
    <input type="number" name="id_plato" id="id_plato" min="1" required><br><br>

    <label for="cantidad">Cantidad:</label>
    <input type="number" name="cantidad" id="cantidad" min="1" required><br><br>

    <label for="total">Total (Calculado manual):</label>
    <input type="number" name="total" id="total" step="0.01" min="0.01" required><br><br>

    <button type="submit">Guardar</button>
</form>
