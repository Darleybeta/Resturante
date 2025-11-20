<?php
require_once __DIR__ . "/../configuracion/conexion.php";

class Usuarios {

    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    // Registrar nuevo usuario
    public function registrar($nombre, $email, $password, $telefono = null) {
        $password_hash = password_hash($password, PASSWORD_BCRYPT);
        $rol = "Cliente"; // Por defecto todos los nuevos son clientes

        $sql = "INSERT INTO usuarios (nombre_usuario, email, contrasena, telefono, rol)
                VALUES (:nombre, :email, :password, :telefono, :rol)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":password", $password_hash);
        $stmt->bindParam(":telefono", $telefono);
        $stmt->bindParam(":rol", $rol);
        return $stmt->execute();
    }

    // Buscar usuario por email
    public function obtenerPorEmail($email) {
        $sql = "SELECT * FROM usuarios WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Actualizar perfil
    public function actualizar($id, $nombre, $email, $telefono) {
        $sql = "UPDATE usuarios
                SET nombre_usuario = :nombre, email = :email, telefono = :telefono
                WHERE id_usuario = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":telefono", $telefono);
        return $stmt->execute();
    }

    // Actualizar perfil con opción de cambiar contraseña
    public function actualizarPerfil($id, $nombre, $email, $telefono, $password = null) {
        if (!empty($password)) {
            $password_hash = password_hash($password, PASSWORD_BCRYPT);
            $sql = "UPDATE usuarios
                    SET nombre_usuario = :nombre, email = :email, telefono = :telefono, contrasena = :password
                    WHERE id_usuario = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(":id", $id);
            $stmt->bindParam(":nombre", $nombre);
            $stmt->bindParam(":email", $email);
            $stmt->bindParam(":telefono", $telefono);
            $stmt->bindParam(":password", $password_hash);
            return $stmt->execute();
        }

        // Si no se proporcionó contraseña, reutilizar el método existente
        return $this->actualizar($id, $nombre, $email, $telefono);
    }
}
?>
