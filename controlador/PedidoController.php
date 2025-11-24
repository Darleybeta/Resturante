<?php
require_once "../modelo/pedido.php";

class PedidoController {

    // Listar todos los pedidos
    public function listar() {
        $pedido = new Pedido();
        $datos = $pedido->listarPedidos();
        require "../vista/view/pedidos.php";
    }

    // Registrar un pedido
    public function registrar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_cliente = intval($_POST["id_cliente"] ?? 0);
            $id_plato   = intval($_POST["id_plato"] ?? 0);
            $cantidad   = intval($_POST["cantidad"] ?? 0);
            $total      = floatval($_POST["total"] ?? 0);

            if ($id_cliente > 0 && $id_plato > 0 && $cantidad > 0 && $total > 0) {
                $pedido = new Pedido();
                $pedido->crear($id_cliente, $id_plato, $cantidad, $total);
                header("Location: PedidoController.php?accion=listar");
                exit;
            } else {
                echo "<p style='color:red;text-align:center;'>Todos los campos deben ser mayores que cero.</p>";
            }
        }

        require "../vista/view/registrar_pedido.php";
    }

    // Eliminar pedido
    public function eliminar() {
        if (isset($_GET['id'])) {
            $pedido = new Pedido();
            $pedido->eliminar(intval($_GET['id']));
        }
        header("Location: PedidoController.php?accion=listar");
        exit;
    }
}

// Determinar acción
$accion = $_GET["accion"] ?? "listar";
$controller = new PedidoController();

switch ($accion) {
    case "listar":
        $controller->listar();
        break;
    case "registrar":
        $controller->registrar();
        break;
    case "eliminar":
        $controller->eliminar();
        break;
    default:
        $controller->listar();
        break;
}
?>
