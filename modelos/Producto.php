<?php
require_once __DIR__ . "/../config/Conexion.php";

class Producto {
    private $pdo;

    public function __construct() {
        $conexion = new Conexion();
        $this->pdo = $conexion->conectar();
    }

    // Devuelve todos los productos
    public function listar() {
        $sql = "SELECT * FROM tblproductos ORDER BY Id DESC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Busca productos por nombre o marca
    public function buscar($texto) {
        $sql = "SELECT * FROM tblproductos
                WHERE Nombre LIKE :t OR Marca LIKE :t
                ORDER BY Id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([":t" => "%" . $texto . "%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Devuelve un producto por su Id
    public function obtenerPorId($id) {
        $sql = "SELECT * FROM tblproductos WHERE Id = :id LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([":id" => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Crea un producto nuevo
    public function crear($nombre, $marca, $existencia, $costo, $venta) {
        $sql = "INSERT INTO tblproductos (Nombre, Marca, Existencia, Costo, Venta)
                VALUES (:n, :m, :e, :c, :v)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ":n" => $nombre,
            ":m" => $marca,
            ":e" => $existencia,
            ":c" => $costo,
            ":v" => $venta
        ]);
    }

    // Actualiza un producto existente
    public function actualizar($id, $nombre, $marca, $existencia, $costo, $venta) {
        $sql = "UPDATE tblproductos
                SET Nombre = :n, Marca = :m, Existencia = :e, Costo = :c, Venta = :v
                WHERE Id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ":n" => $nombre,
            ":m" => $marca,
            ":e" => $existencia,
            ":c" => $costo,
            ":v" => $venta,
            ":id" => $id
        ]);
    }

    // Elimina un producto
    public function eliminar($id) {
        $sql = "DELETE FROM tblproductos WHERE Id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([":id" => $id]);
    }
}
?>