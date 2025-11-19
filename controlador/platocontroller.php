<?php
require_once __DIR__ . "/../configuracion/conexion.php";
require_once __DIR__ . "/../modelo/platos.php";

class platocontroller {

    private $modelplato;

    public function __construct() {
        $this->modelplato = new Platos();
    }

    //  Registrar un nuevo plato
    public function RegistrarPlato() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['id'])) {
            $nombrepla = $_POST['nombre'] ?? '';
            $precio = $_POST['precio'] ?? '';
            $foto_url = null;

            if (!empty($_FILES['foto_url']['name'])) {
                $nombreImagen = basename($_FILES['foto_url']['name']);
                $directorio = __DIR__ . "/../vista/IMG/";

                // Crear carpeta si no existe
                if (!file_exists($directorio)) {
                    mkdir($directorio, 0755, true);
                }

                $ruta = $directorio . $nombreImagen;

                if (move_uploaded_file($_FILES['foto_url']['tmp_name'], $ruta)) {
                    $foto_url = "IMG/" . $nombreImagen;
                } else {
                    echo " Error al subir la imagen.";
                    return;
                }
            }

            $this->modelplato->registrar($nombrepla, $precio, $foto_url);
            header("Location: ../vista/view/plato.php");
            exit;
        }
    }

    //  Listar todos los platos
    public function listarPlatos() {
        return $this->modelplato->obtenerPlatos();
    }

    //  Ver plato por ID
    public function verPlato($id) {
        return $this->modelplato->obtenerPlatoPorId($id);
    }

    //  Actualizar plato existente
    public function actualizarPlato() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
            $id = $_POST['id'] ?? '';
            $nombrepla = $_POST['nombre'] ?? '';
            $precio = $_POST['precio'] ?? '';
            $foto_url = null;

            if (!empty($_FILES['foto_url']['name'])) {
                $nombreImagen = basename($_FILES['foto_url']['name']);
                $directorio = __DIR__ . "/../vista/IMG/";

                if (!file_exists($directorio)) {
                    mkdir($directorio, 0755, true);
                }

                $ruta = $directorio . $nombreImagen;

                if (move_uploaded_file($_FILES['foto_url']['tmp_name'], $ruta)) {
                    $foto_url = "IMG/" . $nombreImagen;
                } else {
                    echo " Error al subir la imagen.";
                    return;
                }
            }

            $this->modelplato->actualizar($id, $nombrepla, $precio, $foto_url);
            header("Location: ../vista/view/plato.php");
            exit;
        }
    }

    //  Eliminar plato por ID
    public function eliminarPlato() {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $this->modelplato->eliminar($id);
            header("Location: ../vista/view/plato.php");
            exit;
        }
    }
}

//  Router: ejecuta según la acción enviada
$objeto = new platocontroller();

if (isset($_GET['accion'])) {
    switch ($_GET['accion']) {
        case 'eliminar':
            $objeto->eliminarPlato();
            break;
        case 'actualizar':
            $objeto->actualizarPlato();
            break;
        default:
            $objeto->RegistrarPlato();
            break;
    }
} else {
    $objeto->RegistrarPlato();
}
?>
