<?php
require_once __DIR__ . "/../configuracion/conexion.php";

class Reservas {

    private $conexion;

    public function __construct(){
        $this->conexion = Database::connect();
    }

    // Crear reserva y devolver ID recién creado
    public function crear($id_cliente, $fecha, $hora, $personas){
        $sql = "INSERT INTO reservas (id_cliente, fecha_reserva, hora_reserva, numero_personas)
                VALUES (?,?,?,?)";

        $query = $this->conexion->prepare($sql);
        $query->execute([$id_cliente, $fecha, $hora, $personas]);
        return $this->conexion->lastInsertId();
    }

    // Obtener reserva por ID
    public function obtenerPorId($id_reserva){
        $sql = "SELECT r.id_reserva, r.id_cliente, c.nombre AS cliente,
                       r.fecha_reserva, r.hora_reserva, r.numero_personas
                FROM reservas r
                INNER JOIN clientes c ON r.id_cliente = c.id_cliente
                WHERE r.id_reserva = ?";

        $query = $this->conexion->prepare($sql);
        $query->execute([$id_reserva]);
        return $query->fetch(PDO::FETCH_ASSOC);
    }

    // Eliminar reserva
    public function eliminar($id){
        $sql = "DELETE FROM reservas WHERE id_reserva = ?";
        $query = $this->conexion->prepare($sql);
        return $query->execute([$id]);
    }

    // Listar reservas
    public function listarReservas(){
        $sql = "SELECT r.id_reserva, r.id_cliente, c.nombre AS cliente,
                       r.fecha_reserva, r.hora_reserva, r.numero_personas
                FROM reservas r
                INNER JOIN clientes c ON r.id_cliente = c.id_cliente";

        $query = $this->conexion->prepare($sql);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
