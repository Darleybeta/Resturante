<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once __DIR__ . "/../modelo/usuarios.php";

class UsuarioController {

    private $model;

    public function __construct() {
        $this->model = new Usuarios();
    }

    // Registrar usuario
    public function registrarUsuario() {
        $method = $_SERVER['REQUEST_METHOD'] ?? '';
        if ($method === 'POST') {
            $nombre = $_POST['nombre'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $telefono = $_POST['telefono'] ?? '';

            if ($this->model->registrar($nombre, $email, $password, $telefono)) {
                header("Location: ../vista/view/login.php?registro=exito");
                exit;
            } else {
                echo "Error al registrar usuario.";
            }
        }
    }

    // Iniciar sesión
    public function loginUsuario() {
        $method = $_SERVER['REQUEST_METHOD'] ?? '';
        if ($method === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $usuario = $this->model->obtenerPorEmail($email);

            if ($usuario && password_verify($password, $usuario['contrasena'])) {
                $_SESSION['usuario'] = [
                    'id' => $usuario['id_usuario'],
                    'nombre' => $usuario['nombre_usuario'],
                    'email' => $usuario['email'],
                    'telefono' => $usuario['telefono'],
                    'rol' => $usuario['rol']
                ];

                if ($usuario['rol'] === 'Administrador') {
                    header("Location: ../vista/view/plato.php");
                } else {
                    header("Location: ../vista/view/perfil_usuario.php");
                }
                exit;
            } else {
                header("Location: ../vista/view/login.php?error=1");
                exit;
            }
        }
    }

    // Cerrar sesión
    public function logout() {
        session_destroy();
        header("Location: ../vista/view/login.php");
        exit;
    }

    // Editar perfil de usuario
    public function editarPerfil() {
        if (!isset($_SESSION['usuario'])) {
            header("Location: ../vista/view/login.php");
            exit;
        }

        $method = $_SERVER['REQUEST_METHOD'] ?? '';
        if ($method === 'POST') {
            $id = $_SESSION['usuario']['id'];
            $nombre = $_POST['nombre'] ?? '';
            $email = $_POST['email'] ?? '';
            $telefono = $_POST['telefono'] ?? '';
            $password = $_POST['password'] ?? '';

            $exito = $this->model->actualizarPerfil($id, $nombre, $email, $telefono, $password);

            if ($exito) {
                $_SESSION['usuario']['nombre'] = $nombre;
                $_SESSION['usuario']['email'] = $email;
                $_SESSION['usuario']['telefono'] = $telefono;

                header("Location: ../vista/view/perfil_usuario.php?edit=ok");
            } else {
                echo "Error al actualizar el perfil.";
            }
            exit;
        }
    }
}

// Ejecutar el controlador solo en entorno web
if (php_sapi_name() !== 'cli' && isset($_GET['action'])) {
    $controller = new UsuarioController();

    switch ($_GET['action']) {
        case 'registrar':
            $controller->registrarUsuario();
            break;
        case 'login':
            $controller->loginUsuario();
            break;
        case 'logout':
            $controller->logout();
            break;
        case 'editar':
            $controller->editarPerfil();
            break;
        default:
            echo "Acción no reconocida.";
            break;
    }
}
?>
