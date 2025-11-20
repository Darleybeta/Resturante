<?php
// Incluye el controlador
require_once "../../controlador/PedidoController.php";

// Crea una instancia del controlador y llama al método listar
$controller = new PedidoController();
$controller->listar();
