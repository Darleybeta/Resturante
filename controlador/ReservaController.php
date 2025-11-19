<?php
require_once "../modelo/reservas.php";

class ReservaController {

    // Mostrar todas las reservas (RF-23)
    public function listar() {
        $reservas = new Reservas();
        $datos = $reservas->listarReservas();
        require "../vista/view/reservas.php";
    }

    // Registrar una nueva reserva (RF-19 crear)
    public function registrar() {
        if (!empty($_POST)) {
            $reservas = new Reservas();
            $reservas->crear(
                $_POST['id_cliente'],
                $_POST['fecha_reserva'],
                $_POST['hora_reserva'],
                $_POST['numero_personas']
            );

            // Redirige de nuevo a la lista
            header("Location: ../controlador/ReservaController.php");
            exit();
        }

        require "../vista/view/registrar_reserva.php";
    }

    // Actualizar estado o modificar reserva (RF-24)
    public function actualizar() {
        if (isset($_POST['id_reserva']) && isset($_POST['estado'])) {
            $reservas = new Reservas();
            $reservas->actualizarEstado($_POST['id_reserva'], $_POST['estado']);
        }

        header("Location: ../controlador/ReservaController.php");
        exit();
    }

    // Eliminar reserva (opcional)
    public function eliminar() {
        if (isset($_GET['id'])) {
            $reservas = new Reservas();
            $reservas->eliminar($_GET['id']);
        }

        header("Location: ../controlador/ReservaController.php");
        exit();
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
