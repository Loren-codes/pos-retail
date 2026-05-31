<?php
require_once __DIR__ . "/../config/Conexion.php";

class Usuario {
    private $pdo;

    public function __construct() {
        $conexion = new Conexion();
        $this->pdo = $conexion->conectar();
    }

    // Busca un usuario por su correo
    public function buscarPorCorreo($correo) {
        $sql = "SELECT * FROM tblusuarios WHERE Correo = :correo LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([":correo" => $correo]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Verifica correo + contraseña. Devuelve los datos si son correctos, o false si no.
    public function verificarLogin($correo, $clave) {
        $usuario = $this->buscarPorCorreo($correo);

        if ($usuario && password_verify($clave, $usuario["PasswordHash"])) {
            return $usuario;
        }
        return false;
    }
}
?>