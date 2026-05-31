<?php
require_once __DIR__ . "/../config/Conexion.php";

class Compra {
    private $pdo;

    public function __construct() {
        $conexion = new Conexion();
        $this->pdo = $conexion->conectar();
    }

    // Lista todas las compras (con nombre del proveedor)
    public function listar() {
        $sql = "SELECT c.*, p.Nombre AS NombreProveedor,
                       (SELECT SUM(d.Costo * d.Cantidad) FROM tblcompradetalle d WHERE d.CompraId = c.Id) AS Total
                FROM tblcompras c
                LEFT JOIN tblproveedores p ON c.ProveedorId = p.Id
                ORDER BY c.Id DESC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtiene una compra con su detalle (para el comprobante)
    public function obtenerConDetalle($idCompra) {
        // datos de la compra
        $sql = "SELECT c.*, p.Nombre AS NombreProveedor
                FROM tblcompras c
                LEFT JOIN tblproveedores p ON c.ProveedorId = p.Id
                WHERE c.Id = :id LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([":id" => $idCompra]);
        $compra = $stmt->fetch(PDO::FETCH_ASSOC);

        // detalle (productos comprados)
        $sqlDet = "SELECT d.*, p.Nombre AS NombreProducto
                   FROM tblcompradetalle d
                   INNER JOIN tblproductos p ON d.ProductoId = p.Id
                   WHERE d.CompraId = :id";
        $stmtDet = $this->pdo->prepare($sqlDet);
        $stmtDet->execute([":id" => $idCompra]);
        $detalle = $stmtDet->fetchAll(PDO::FETCH_ASSOC);

        return ["compra" => $compra, "detalle" => $detalle];
    }

    /**
     * Registra una compra completa.
     * $items = array de productos: [ ['id'=>1,'cantidad'=>5,'costo'=>30,'nombre'=>'X'], ... ]
     */
    public function registrar($idProveedor, $items) {
        try {
            $this->pdo->beginTransaction();

            // 1. Insertar la compra (cabecera)
            $sqlC = "INSERT INTO tblcompras (ProveedorId) VALUES (:prov)";
            $stmtC = $this->pdo->prepare($sqlC);
            $stmtC->execute([":prov" => $idProveedor]);
            $idCompra = $this->pdo->lastInsertId();

            // 2. Por cada producto: detalle + SUMAR stock + kardex entrada
            foreach ($items as $it) {

                // 2a. Detalle de la compra
                $sqlD = "INSERT INTO tblcompradetalle (CompraId, ProductoId, Costo, Cantidad)
                         VALUES (:c, :p, :co, :ca)";
                $this->pdo->prepare($sqlD)->execute([
                    ":c" => $idCompra,
                    ":p" => $it["id"],
                    ":co" => $it["costo"],
                    ":ca" => $it["cantidad"]
                ]);

                // 2b. SUMAR stock al producto (lo opuesto a Ventas)
                $sqlS = "UPDATE tblproductos
                         SET Existencia = Existencia + :c, Costo = :co
                         WHERE Id = :p";
                $this->pdo->prepare($sqlS)->execute([
                    ":c" => $it["cantidad"],
                    ":co" => $it["costo"],
                    ":p" => $it["id"]
                ]);

                // 2c. Registrar Kardex (entrada = tipo 1 'Compra')
                $sqlK = "INSERT INTO tblproductomovimientos
                         (ProductoId, TipoMovimientoId, Entrada, Salida, Costo, Venta)
                         VALUES (:p, 1, :ent, 0, :co, 0)";
                $this->pdo->prepare($sqlK)->execute([
                    ":p" => $it["id"],
                    ":ent" => $it["cantidad"],
                    ":co" => $it["costo"]
                ]);
            }

            $this->pdo->commit();
            return $idCompra;

        } catch (Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }
}
?>