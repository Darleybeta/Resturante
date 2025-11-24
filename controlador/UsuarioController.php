<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

require_once __DIR__ . "/../modelo/usuario.php";

class UsuarioController {

    private $model;

    public function __construct() {
        $this->model = new Usuario();
    }

    /* =======================================
       REGISTRAR USUARIO (registro.php)
    ======================================= */
    public function registrarUsuario() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nombre = $_POST['nombre'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $telefono = $_POST['telefono'] ?? '';
            $rol = "Cliente"; // rol por defecto

            if ($this->model->crearUsuarios($nombre, $email, $password, $telefono, $rol)) {
                header("Location: ../vista/view/login.php?registro=exito");
                exit;
            } else {
                echo "Error al registrar usuario.";
            }
        }
    }

    /* =======================================
       INICIAR SESIÓN
    ======================================= */
    public function loginUsuario() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $usuario = $this->model->login($email, $password);

            if ($usuario) {
                $_SESSION['usuario'] = $usuario;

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

    /* =======================================
       CERRAR SESIÓN
    ======================================= */
    public function logout() {
        session_destroy();
        header("Location: ../vista/view/login.php");
        exit;
    }

    /* =======================================
       ACTUALIZAR USUARIO (administrador)
    ======================================= */
    public function actualizar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $id = $_POST['id_usuario'] ?? '';
            $nombre = $_POST['nombre'] ?? '';
            $email = $_POST['email'] ?? '';
            $telefono = $_POST['telefono'] ?? '';
            $rol = $_POST['rol'] ?? 'Cliente';

            if ($this->model->actualizarUsuario($id, $nombre, $email, $telefono, $rol)) {
                header("Location: ../vista/view/usuarios.php?actualizado=1");
                exit;
            } else {
                echo "Error al actualizar usuario.";
            }
        }
    }

    /* =======================================
       ELIMINAR USUARIO
    ======================================= */
    public function eliminar() {
        $id = $_POST['id_usuario'] ?? null;

        if ($id && $this->model->eliminarUsuario($id)) {
            header("Location: ../vista/view/usuarios.php?eliminado=1");
            exit;
        } else {
            echo "Error al eliminar usuario.";
        }
    }

    /* =======================================
       ACTUALIZAR PERFIL DE USUARIO LOGUEADO
    ======================================= */
    public function editarPerfil() {
        if (!isset($_SESSION['usuario'])) {
            header("Location: ../vista/view/login.php");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $id = $_SESSION['usuario']['id_usuario'];
            $nombre = $_POST['nombre'] ?? '';
            $email = $_POST['email'] ?? '';
            $telefono = $_POST['telefono'] ?? '';
            $password = $_POST['password'] ?? '';

            if ($this->model->actualizarPerfil($id, $nombre, $email, $telefono, $password)) {

                $_SESSION['usuario']['nombre_usuario'] = $nombre;
                $_SESSION['usuario']['email'] = $email;
                $_SESSION['usuario']['telefono'] = $telefono;

                header("Location: ../vista/view/perfil_usuario.php?edit=ok");
                exit;
            } else {
                echo "Error al actualizar el perfil.";
            }
        }
    }
}

/* =======================================
   MANEJO DE ACCIONES POR POST
======================================= */
$controller = new UsuarioController();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {

    switch ($_POST['accion']) {

        case 'crear':
            $controller->registrarUsuario();
            break;

        case 'actualizar':
            $controller->actualizar();
            break;

        case 'eliminar':
            $controller->eliminar();
            break;
    }
}

/* =======================================
   MANEJO DE ACCIONES POR GET
======================================= */
if (isset($_GET['action'])) {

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
    }
}
?>
