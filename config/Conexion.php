<?php
class Conexion {
    private $host = "localhost";
    private $bd   = "pos_retail";
    private $usuario = "root";
    private $clave   = "";
    private $pdo;

    public function conectar() {
        try {
            $this->pdo = new PDO(
                "mysql:host={$this->host};dbname={$this->bd};charset=utf8mb4",
                $this->usuario,
                $this->clave
            );
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->pdo;
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }
}
?>