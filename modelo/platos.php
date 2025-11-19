<?php
require_once __DIR__ . "/../configuracion/conexion.php";

class Platos {

    private $db;

    public function __construct() {
        $this->db = Database::connect(); 
    }

    // Método para registrar un plato
    public function registrar($nombre, $precio, $foto_url) {
        $sql = "INSERT INTO platos(nombre, precio, foto_url) VALUES (:nombre, :precio, :foto_url)";
        $res = $this->db->prepare($sql);
        $res->bindParam(":nombre", $nombre);
        $res->bindParam(":precio", $precio);
        $res->bindParam(":foto_url", $foto_url);

        return $res->execute();
    }
// Obtener todos los platos
public function obtenerPlatos() {
    $sql = "SELECT * FROM platos";
    $res = $this->db->query($sql);
    return $res->fetchAll(PDO::FETCH_ASSOC);
}

// Obtener un solo plato por ID
public function obtenerPlatoPorId($id) {
    $sql = "SELECT * FROM platos WHERE id_plato = :id";
    $res = $this->db->prepare($sql);
    $res->bindParam(":id", $id, PDO::PARAM_INT);
    $res->execute();
    return $res->fetch(PDO::FETCH_ASSOC);
}

// Actualizar plato
public function actualizar($id, $nombre, $precio, $foto_url = null) {
    if ($foto_url) {
        $sql = "UPDATE platos SET nombre = :nombre, precio = :precio, foto_url = :foto_url WHERE id_plato = :id";
    } else {
        $sql = "UPDATE platos SET nombre = :nombre, precio = :precio WHERE id_plato = :id";
    }

    $res = $this->db->prepare($sql);
    $res->bindParam(":nombre", $nombre);
    $res->bindParam(":precio", $precio);
    if ($foto_url) {
        $res->bindParam(":foto_url", $foto_url);
    }
    $res->bindParam(":id", $id, PDO::PARAM_INT);

    return $res->execute();
}

// Eliminar plato
public function eliminar($id) {
    $sql = "DELETE FROM platos WHERE id_plato = :id";
    $res = $this->db->prepare($sql);
    $res->bindParam(":id", $id, PDO::PARAM_INT);
    return $res->execute();
}

}
?>
