<?php
require_once __DIR__ . "/../config/Conexion.php";

class Venta {
    private $pdo;

    public function __construct() {
        $conexion = new Conexion();
        $this->pdo = $conexion->conectar();
    }

    // Lista todas las ventas (con nombre del cliente)
    public function listar() {
        $sql = "SELECT v.*, c.Nombre AS NombreCliente
                FROM tblventas v
                LEFT JOIN tblclientes c ON v.ClienteId = c.Id
                ORDER BY v.Id DESC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtiene una venta con su detalle (para el comprobante)
    public function obtenerConDetalle($idVenta) {
        // datos de la venta
        $sql = "SELECT v.*, c.Nombre AS NombreCliente
                FROM tblventas v
                LEFT JOIN tblclientes c ON v.ClienteId = c.Id
                WHERE v.Id = :id LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([":id" => $idVenta]);
        $venta = $stmt->fetch(PDO::FETCH_ASSOC);

        // detalle (productos vendidos)
        $sqlDet = "SELECT d.*, p.Nombre AS NombreProducto
                   FROM tblventadetalle d
                   INNER JOIN tblproductos p ON d.ProductoId = p.Id
                   WHERE d.VentaId = :id";
        $stmtDet = $this->pdo->prepare($sqlDet);
        $stmtDet->execute([":id" => $idVenta]);
        $detalle = $stmtDet->fetchAll(PDO::FETCH_ASSOC);

        return ["venta" => $venta, "detalle" => $detalle];
    }

    /**
     * Registra una venta completa.
     * $items = array de productos: [ ['id'=>1,'cantidad'=>2,'precio'=>50,'nombre'=>'X'], ... ]
     */
    public function registrar($idCliente, $idUsuario, $items, $descuento, $formaPago) {
        try {
            // Iniciamos una transacción (todo o nada)
            $this->pdo->beginTransaction();

            // 1. Calcular subtotal
            $subtotal = 0;
            foreach ($items as $it) {
                $subtotal += $it["precio"] * $it["cantidad"];
            }
            $total = $subtotal - $descuento;

            // 2. Insertar la venta (cabecera)
            $sqlV = "INSERT INTO tblventas (ClienteId, UsuarioId, SubTotal, Descuento, Total, FormaPago)
                     VALUES (:cli, :usu, :sub, :desc, :tot, :fp)";
            $stmtV = $this->pdo->prepare($sqlV);
            $stmtV->execute([
                ":cli" => $idCliente ?: null,
                ":usu" => $idUsuario,
                ":sub" => $subtotal,
                ":desc" => $descuento,
                ":tot" => $total,
                ":fp" => $formaPago
            ]);
            $idVenta = $this->pdo->lastInsertId();

            // 3. Por cada producto: detalle + descontar stock + kardex
            foreach ($items as $it) {
                $totalLinea = $it["precio"] * $it["cantidad"];

                // 3a. Detalle de venta
                $sqlD = "INSERT INTO tblventadetalle (VentaId, ProductoId, Cantidad, PrecioUnitario, Total)
                         VALUES (:v, :p, :c, :pu, :t)";
                $this->pdo->prepare($sqlD)->execute([
                    ":v" => $idVenta,
                    ":p" => $it["id"],
                    ":c" => $it["cantidad"],
                    ":pu" => $it["precio"],
                    ":t" => $totalLinea
                ]);

                // 3b. Descontar stock
                $sqlS = "UPDATE tblproductos SET Existencia = Existencia - :c WHERE Id = :p";
                $this->pdo->prepare($sqlS)->execute([
                    ":c" => $it["cantidad"],
                    ":p" => $it["id"]
                ]);

                // 3c. Registrar en Kardex (movimiento de salida = tipo 2 'Venta')
                $saldo = $this->obtenerSaldoActual($it["id"]);
                $sqlK = "INSERT INTO tblproductomovimientos
                         (ProductoId, TipoMovimientoId, Entrada, Salida, Costo, Venta)
                         VALUES (:p, 2, 0, :sal, 0, :ven)";
                $this->pdo->prepare($sqlK)->execute([
                    ":p" => $it["id"],
                    ":sal" => $it["cantidad"],
                    ":ven" => $it["precio"]
                ]);
            }

            // 4. Si es a crédito, crear cuenta por cobrar
            if ($formaPago === "credito" && $idCliente) {
                $sqlC = "INSERT INTO tblcuentaxcobrar (ClienteId, VentaId, Total, SaldoPendiente, Estado)
                         VALUES (:cli, :v, :tot, :sal, 'pendiente')";
                $this->pdo->prepare($sqlC)->execute([
                    ":cli" => $idCliente,
                    ":v" => $idVenta,
                    ":tot" => $total,
                    ":sal" => $total
                ]);
            }

            // Confirmamos todo
            $this->pdo->commit();
            return $idVenta;

        } catch (Exception $e) {
            // Si algo falla, deshacemos todo
            $this->pdo->rollBack();
            return false;
        }
    }

    // Devuelve la existencia actual de un producto
    private function obtenerSaldoActual($idProducto) {
        $sql = "SELECT Existencia FROM tblproductos WHERE Id = :p";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([":p" => $idProducto]);
        return (int)$stmt->fetchColumn();
    }
}
?>