<?php
require_once __DIR__ . "/../configuracion/conexion.php";

class Pedido {

    private $conexion;

    public function __construct(){
        $this->conexion = Database::connect();
    }

    // Listar todos los pedidos con nombres de cliente y plato
    public function listarPedidos(){
        $sql = "SELECT p.id_pedido, c.nombre AS cliente, pl.nombre AS plato,
                       p.cantidad, p.fecha_pedido, p.total
                FROM pedidos p
                INNER JOIN clientes c ON p.id_cliente = c.id_cliente
                INNER JOIN platos pl ON p.id_plato = pl.id_plato
                ORDER BY p.fecha_pedido DESC";

        $query = $this->conexion->prepare($sql);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    // Crear un nuevo pedido
    public function crear($id_cliente, $id_plato, $cantidad, $total){
        $sql = "INSERT INTO pedidos (id_cliente, id_plato, cantidad, fecha_pedido, total)
                VALUES (?, ?, ?, NOW(), ?)";

        $query = $this->conexion->prepare($sql);
        return $query->execute([$id_cliente, $id_plato, $cantidad, $total]);
    }
}
?>
