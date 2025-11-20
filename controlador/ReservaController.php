<?php
require_once "../modelo/reservas.php";

class ReservaController {

    // Mostrar todas las reservas
 public function listar() {
    $reservas = new Reservas();
    $datos = $reservas->listarReservas(); // Trae todas las reservas
    require "../vista/view/reservas.php"; // Carga la vista
}


    // Registrar una nueva reserva
    public function registrar() {
        if (!empty($_POST)) {
            $reservas = new Reservas();
            $id_reserva = $reservas->crear(
                $_POST['id_cliente'],
                $_POST['fecha_reserva'],
                $_POST['hora_reserva'],
                $_POST['numero_personas']
            );

            // Redirige a la página independiente con CSS
            header("Location: ../vista/view/ver_reserva.php?id=" . $id_reserva);
            exit();
        }

        require "../vista/view/registrar_reserva.php";
    }

    // Actualizar estado o modificar reserva
    public function actualizar() {
        if (isset($_GET['id']) && isset($_GET['estado'])) {
            $reservas = new Reservas();
            $reservas->actualizarEstado($_GET['id'], $_GET['estado']);
        }
        $this->listar();
    }

    // Eliminar reserva
    public function eliminar() {
        if (isset($_GET['id'])) {
            $reservas = new Reservas();
            $reservas->eliminar($_GET['id']);
        }
        $this->listar();
    }
}

// Determinar acción
$accion = $_GET["accion"] ?? "listar";
$controller = new ReservaController();

switch ($accion) {
    case "listar":
        $controller->listar();
        break;
    case "registrar":
        $controller->registrar();
        break;
    case "actualizar":
        $controller->actualizar();
        break;
    case "eliminar":
        $controller->eliminar();
        break;
    default:
        $controller->listar();
        break;
}
?>
