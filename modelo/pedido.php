<?php
require_once __DIR__ . '/../configuracion/conexion.php';

class Pedido {
    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    // Crear pedido
    public function crear($id_cliente, $id_plato, $cantidad, $total) {
        $sql = "INSERT INTO pedidos (id_cliente, id_plato, cantidad, total)
                VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_cliente, $id_plato, $cantidad, $total]);
    }

    // Listar todos los pedidos
    public function listarPedidos() {
        $sql = "SELECT p.id_pedido, u.nombre_usuario AS cliente, pl.nombre AS plato,
                       p.cantidad, p.total
                FROM pedidos p
                INNER JOIN usuarios u ON p.id_cliente = u.id_usuario
                INNER JOIN platos pl ON p.id_plato = pl.id_plato";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Eliminar pedido
    public function eliminar($id) {
        $sql = "DELETE FROM pedidos WHERE id_pedido = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
}
?>
