<?php
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../modelos/Compra.php";

$idCompra = (int)($_GET["id"] ?? 0);
$modeloCompra = new Compra();
$datos = $modeloCompra->obtenerConDetalle($idCompra);

$compra = $datos["compra"];
$detalle = $datos["detalle"];

if (!$compra) {
    header("Location: compras.php");
    exit;
}

// Calcular total
$total = 0;
foreach ($detalle as $d) {
    $total += $d["Costo"] * $d["Cantidad"];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TechStore POS · Comprobante de Compra</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <style>
        @media print {
            .no-imprimir { display: none !important; }
            body { background: #FFFFFF !important; }
            .app-layout { display: block !important; }
            .main-content { margin: 0 !important; padding: 0 !important; }
        }
    </style>
</head>
<body class="dashboard">
    <div class="app-layout">

        <div class="no-imprimir"><?php include "sidebar.php"; ?></div>

        <main class="main-content">

            <div class="header-pagina no-imprimir">
                <div>
                    <h1>Comprobante de Compra 🧾</h1>
                    <p class="subtitulo-pagina">Compra registrada correctamente. El inventario fue actualizado.</p>
                </div>
                <div style="display:flex; gap:10px;">
                    <button onclick="window.print()" class="btn btn-secundario">🖨️ Imprimir</button>
                    <a href="compras.php" class="btn btn-primario">➕ Nueva compra</a>
                </div>
            </div>

            <div class="comprobante">
                <div class="comp-header">
                    <h2>TechStore</h2>
                    <p style="color:#5E7488; font-size:13px;">Comprobante de Compra · Innovación y control</p>
                    <p style="color:#5E7488; font-size:12px; margin-top:8px;">
                        Compra #<?php echo str_pad($compra["Id"], 6, "0", STR_PAD_LEFT); ?>
                    </p>
                </div>

                <div style="font-size:13px; color:#5E7488; margin-bottom:14px;">
                    <div class="comp-linea">
                        <span>Fecha:</span>
                        <span><?php echo date("d/m/Y H:i", strtotime($compra["Fecha"])); ?></span>
                    </div>
                    <div class="comp-linea">
                        <span>Proveedor:</span>
                        <span><?php echo htmlspecialchars($compra["NombreProveedor"] ?? "—"); ?></span>
                    </div>
                </div>

                <div style="border-top:2px dashed #D6E2E8; border-bottom:2px dashed #D6E2E8; padding:14px 0;">
                    <?php foreach ($detalle as $d): ?>
                        <div class="comp-linea">
                            <span>
                                <?php echo htmlspecialchars($d["NombreProducto"]); ?>
                                <br><span style="font-size:11px;">
                                    <?php echo $d["Cantidad"]; ?> x Q<?php echo number_format($d["Costo"], 2); ?>
                                </span>
                            </span>
                            <span>Q<?php echo number_format($d["Costo"] * $d["Cantidad"], 2); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div style="margin-top:14px;">
                    <div class="comp-linea comp-total">
                        <span>TOTAL:</span>
                        <span>Q<?php echo number_format($total, 2); ?></span>
                    </div>
                </div>

                <p style="text-align:center; color:#5E7488; font-size:12px; margin-top:20px;">
                    El inventario ha sido actualizado automáticamente 📦
                </p>
            </div>

        </main>
    </div>
</body>
</html>