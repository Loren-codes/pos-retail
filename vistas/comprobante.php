<?php
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../modelos/Venta.php";

$idVenta = (int)($_GET["id"] ?? 0);
$modeloVenta = new Venta();
$datos = $modeloVenta->obtenerConDetalle($idVenta);

$venta = $datos["venta"];
$detalle = $datos["detalle"];

// Si la venta no existe, regresamos
if (!$venta) {
    header("Location: ventas.php");
    exit;
}

// Texto bonito de la forma de pago
$formasPago = [
    "contado" => "Contado",
    "tarjeta" => "Tarjeta",
    "credito" => "Crédito"
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TechStore POS · Comprobante</title>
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
                    <h1>Comprobante de Venta 🧾</h1>
                    <p class="subtitulo-pagina">Venta registrada correctamente.</p>
                </div>
                <div style="display:flex; gap:10px;">
                    <button onclick="window.print()" class="btn btn-secundario">🖨️ Imprimir</button>
                    <a href="ventas.php" class="btn btn-primario">➕ Nueva venta</a>
                </div>
            </div>

            <!-- El comprobante -->
            <div class="comprobante">
                <div class="comp-header">
                    <h2>TechStore</h2>
                    <p style="color:#5E7488; font-size:13px;">POS Retail · Innovación y control</p>
                    <p style="color:#5E7488; font-size:12px; margin-top:8px;">
                        Comprobante de venta #<?php echo str_pad($venta["Id"], 6, "0", STR_PAD_LEFT); ?>
                    </p>
                </div>

                <div style="font-size:13px; color:#5E7488; margin-bottom:14px;">
                    <div class="comp-linea">
                        <span>Fecha:</span>
                        <span><?php echo date("d/m/Y H:i", strtotime($venta["Fecha"])); ?></span>
                    </div>
                    <div class="comp-linea">
                        <span>Cliente:</span>
                        <span><?php echo htmlspecialchars($venta["NombreCliente"] ?? "Cliente general"); ?></span>
                    </div>
                    <div class="comp-linea">
                        <span>Forma de pago:</span>
                        <span><?php echo $formasPago[$venta["FormaPago"]] ?? $venta["FormaPago"]; ?></span>
                    </div>
                </div>

                <div style="border-top:2px dashed #D6E2E8; border-bottom:2px dashed #D6E2E8; padding:14px 0;">
                    <?php foreach ($detalle as $d): ?>
                        <div class="comp-linea">
                            <span>
                                <?php echo htmlspecialchars($d["NombreProducto"]); ?>
                                <br><span style="font-size:11px;">
                                    <?php echo $d["Cantidad"]; ?> x Q<?php echo number_format($d["PrecioUnitario"], 2); ?>
                                </span>
                            </span>
                            <span>Q<?php echo number_format($d["Total"], 2); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div style="margin-top:14px;">
                    <div class="comp-linea">
                        <span>Subtotal:</span>
                        <span>Q<?php echo number_format($venta["SubTotal"], 2); ?></span>
                    </div>
                    <div class="comp-linea">
                        <span>Descuento:</span>
                        <span>Q<?php echo number_format($venta["Descuento"], 2); ?></span>
                    </div>
                    <div class="comp-linea comp-total">
                        <span>TOTAL:</span>
                        <span>Q<?php echo number_format($venta["Total"], 2); ?></span>
                    </div>
                </div>

                <p style="text-align:center; color:#5E7488; font-size:12px; margin-top:20px;">
                    ¡Gracias por su compra! 🎉
                </p>
            </div>

        </main>
    </div>
</body>
</html>