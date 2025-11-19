<?php
require_once "../modelo/pedido.php";

class PedidoController {

    public function listar(){
        $pedido = new Pedido();
        $datos = $pedido->listarPedidos();
        require "../vista/view/pedidos.php";
    }

    public function registrar(){
        if (!empty($_POST)) {
            $pedido = new Pedido();
            $pedido->crear($_POST["id_cliente"], $_POST["id_plato"], $_POST["cantidad"], $_POST["total"]);
            header("Location: PedidoController.php");
        }

        require "../vista/view/registrar_pedido.php";
    }
}

$accion = $_GET["accion"] ?? "listar";
$controller = new PedidoController();

switch ($accion) {
    case "listar": $controller->listar(); break;
    case "registrar": $controller->registrar(); break;
}
?>
