<?php
require_once __DIR__ . "/../config/Conexion.php";

class Proveedor {
    private $pdo;

    public function __construct() {
        $conexion = new Conexion();
        $this->pdo = $conexion->conectar();
    }

    public function listar() {
        $sql = "SELECT * FROM tblproveedores ORDER BY Id DESC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar($texto) {
        $sql = "SELECT * FROM tblproveedores
                WHERE Nombre LIKE :t OR Telefono LIKE :t OR Correo LIKE :t
                ORDER BY Id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([":t" => "%" . $texto . "%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id) {
        $sql = "SELECT * FROM tblproveedores WHERE Id = :id LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([":id" => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function crear($nombre, $telefono, $correo) {
        $sql = "INSERT INTO tblproveedores (Nombre, Telefono, Correo)
                VALUES (:n, :t, :c)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ":n" => $nombre,
            ":t" => $telefono,
            ":c" => $correo
        ]);
    }

    public function actualizar($id, $nombre, $telefono, $correo) {
        $sql = "UPDATE tblproveedores
                SET Nombre = :n, Telefono = :t, Correo = :c
                WHERE Id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ":n" => $nombre,
            ":t" => $telefono,
            ":c" => $correo,
            ":id" => $id
        ]);
    }

    public function eliminar($id) {
        $sql = "DELETE FROM tblproveedores WHERE Id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([":id" => $id]);
    }
}
?>