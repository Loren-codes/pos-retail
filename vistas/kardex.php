<?php
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../config/Conexion.php";
require_once __DIR__ . "/../modelos/Producto.php";

$conexion = new Conexion();
$pdo = $conexion->conectar();

$modeloProducto = new Producto();
$productos = $modeloProducto->listar();

// Producto seleccionado (si hay)
$idProductoSel = $_GET["producto"] ?? "";

$movimientos = [];
$productoActual = null;
$saldoInicial = 0;

if ($idProductoSel !== "") {
    // Obtenemos los datos del producto
    $productoActual = $modeloProducto->obtenerPorId((int)$idProductoSel);

    // Obtenemos sus movimientos (compras, ventas, devoluciones)
    $sql = "SELECT m.*, t.Nombre AS TipoMovimiento
            FROM tblproductomovimientos m
            INNER JOIN tbltipomovimientos t ON m.TipoMovimientoId = t.Id
            WHERE m.ProductoId = :p
            ORDER BY m.Fecha ASC, m.Id ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([":p" => (int)$idProductoSel]);
    $movimientos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Calculamos el saldo inicial:
    // existencia actual - (todas las entradas - todas las salidas) = saldo inicial real
    if ($productoActual) {
        $totalMovimientos = 0;
        foreach ($movimientos as $mv) {
            $totalMovimientos += (int)$mv["Entrada"] - (int)$mv["Salida"];
        }
        $saldoInicial = (int)$productoActual["Existencia"] - $totalMovimientos;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TechStore POS · Kardex</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body class="dashboard">
    <div class="app-layout">

        <?php include "sidebar.php"; ?>

        <main class="main-content">

            <div class="header-pagina">
                <div>
                    <h1>Kardex de inventario 📊</h1>
                    <p class="subtitulo-pagina">Historial completo de entradas y salidas por producto.</p>
                </div>
            </div>

            <!-- Selector de producto -->
            <div class="panel">
                <form method="GET" style="display:flex; gap:12px; align-items:end;">
                    <div style="flex:1;">
                        <label style="font-size:13px; font-weight:600; color:#16293B; display:block; margin-bottom:7px;">
                            Selecciona un producto para ver su Kardex
                        </label>
                        <select name="producto" onchange="this.form.submit()"
                                style="width:100%; padding:11px 15px; border:1.5px solid #D6E2E8; border-radius:10px; font-size:14px; outline:none;">
                            <option value="">— Selecciona un producto —</option>
                            <?php foreach ($productos as $p): ?>
                                <option value="<?php echo $p["Id"]; ?>"
                                        <?php echo ($idProductoSel == $p["Id"]) ? "selected" : ""; ?>>
                                    <?php echo htmlspecialchars($p["Nombre"]); ?>
                                    (<?php echo htmlspecialchars($p["Marca"]); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </form>
            </div>

            <?php if ($productoActual): ?>

                <!-- Resumen del producto -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icono">📦</div>
                        <div class="stat-label">Producto</div>
                        <div class="stat-valor" style="font-size:18px;">
                            <?php echo htmlspecialchars($productoActual["Nombre"]); ?>
                        </div>
                    </div>

                    <div class="stat-card gold">
                        <div class="stat-icono">📈</div>
                        <div class="stat-label">Existencia actual</div>
                        <div class="stat-valor"><?php echo $productoActual["Existencia"]; ?></div>
                    </div>

                    <div class="stat-card purple">
                        <div class="stat-icono">💰</div>
                        <div class="stat-label">Costo actual</div>
                        <div class="stat-valor">Q<?php echo number_format($productoActual["Costo"], 2); ?></div>
                    </div>

                    <div class="stat-card rose">
                        <div class="stat-icono">🔄</div>
                        <div class="stat-label">Movimientos</div>
                        <div class="stat-valor"><?php echo count($movimientos); ?></div>
                    </div>
                </div>

                <!-- Tabla de movimientos -->
                <div class="tabla-contenedor">
                    <table class="tabla">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Tipo</th>
                                <th>Entrada</th>
                                <th>Salida</th>
                                <th>Costo</th>
                                <th>Precio venta</th>
                                <th>Saldo acumulado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Fila del saldo inicial -->
                            <tr style="background:#F4F7F9;">
                                <td><em>—</em></td>
                                <td>
                                    <span class="chip-stock" style="background:#EAF1F4; color:#5E7488;">
                                        Saldo inicial
                                    </span>
                                </td>
                                <td>—</td>
                                <td>—</td>
                                <td>—</td>
                                <td>—</td>
                                <td><strong><?php echo $saldoInicial; ?></strong></td>
                            </tr>

                            <?php if (count($movimientos) > 0): ?>
                                <?php $saldo = $saldoInicial; ?>
                                <?php foreach ($movimientos as $m): ?>
                                    <?php
                                        $saldo += (int)$m["Entrada"] - (int)$m["Salida"];
                                        $colorTipo = "ok";
                                        if ($m["TipoMovimiento"] == "Venta") $colorTipo = "agotado";
                                        elseif ($m["TipoMovimiento"] == "Devolucion") $colorTipo = "bajo";
                                    ?>
                                    <tr>
                                        <td><?php echo date("d/m/Y H:i", strtotime($m["Fecha"])); ?></td>
                                        <td>
                                            <span class="chip-stock <?php echo $colorTipo; ?>">
                                                <?php echo htmlspecialchars($m["TipoMovimiento"]); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php echo $m["Entrada"] > 0 ? '<strong style="color:#0B7C71;">+' . $m["Entrada"] . '</strong>' : '—'; ?>
                                        </td>
                                        <td>
                                            <?php echo $m["Salida"] > 0 ? '<strong style="color:#C0556A;">-' . $m["Salida"] . '</strong>' : '—'; ?>
                                        </td>
                                        <td><?php echo $m["Costo"] > 0 ? 'Q' . number_format($m["Costo"], 2) : '—'; ?></td>
                                        <td><?php echo $m["Venta"] > 0 ? 'Q' . number_format($m["Venta"], 2) : '—'; ?></td>
                                        <td><strong><?php echo $saldo; ?></strong></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7">
                                        <div class="sin-resultados">
                                            <div class="icono-grande">📊</div>
                                            <p>Este producto aún no tiene movimientos registrados.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            <?php else: ?>

                <!-- Sin producto seleccionado -->
                <div class="panel" style="text-align:center; padding:60px 20px;">
                    <div style="font-size:60px; margin-bottom:15px; opacity:0.5;">📊</div>
                    <h3 style="margin-bottom:10px;">Selecciona un producto</h3>
                    <p style="color:#5E7488;">Elige un producto en el selector de arriba para ver su historial de entradas y salidas.</p>
                </div>

            <?php endif; ?>

        </main>
    </div>
</body>
</html>