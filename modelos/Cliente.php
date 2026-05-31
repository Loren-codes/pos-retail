<?php
require_once __DIR__ . "/../config/Conexion.php";

class Cliente {
    private $pdo;

    public function __construct() {
        $conexion = new Conexion();
        $this->pdo = $conexion->conectar();
    }

    // Lista todos los clientes
    public function listar() {
        $sql = "SELECT * FROM tblclientes ORDER BY Id DESC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Busca clientes por nombre o NIT
    public function buscar($texto) {
        $sql = "SELECT * FROM tblclientes
                WHERE Nombre LIKE :t OR Nit LIKE :t
                ORDER BY Id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([":t" => "%" . $texto . "%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtiene un cliente por su Id
    public function obtenerPorId($id) {
        $sql = "SELECT * FROM tblclientes WHERE Id = :id LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([":id" => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Crear cliente
    public function crear($nombre, $nit, $diasCredito, $limiteCredito) {
        $sql = "INSERT INTO tblclientes (Nombre, Nit, DiasCredito, LimiteCredito)
                VALUES (:n, :nit, :d, :l)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ":n" => $nombre,
            ":nit" => $nit,
            ":d" => $diasCredito,
            ":l" => $limiteCredito
        ]);
    }

    // Actualizar
    public function actualizar($id, $nombre, $nit, $diasCredito, $limiteCredito) {
        $sql = "UPDATE tblclientes
                SET Nombre = :n, Nit = :nit, DiasCredito = :d, LimiteCredito = :l
                WHERE Id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ":n" => $nombre,
            ":nit" => $nit,
            ":d" => $diasCredito,
            ":l" => $limiteCredito,
            ":id" => $id
        ]);
    }

    // Eliminar
    public function eliminar($id) {
        $sql = "DELETE FROM tblclientes WHERE Id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([":id" => $id]);
    }
}
?>