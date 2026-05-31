<?php
session_start();

// Seguridad: si no hay sesión, lo mandamos al login
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

// Conectamos a la BD para sacar estadísticas
require_once __DIR__ . "/../config/Conexion.php";
$conexion = new Conexion();
$pdo = $conexion->conectar();

// Contamos productos, ventas, clientes y cuentas pendientes
$totalProductos = $pdo->query("SELECT COUNT(*) FROM tblproductos")->fetchColumn();
$totalVentasHoy = $pdo->query("SELECT COUNT(*) FROM tblventas WHERE DATE(Fecha) = CURDATE()")->fetchColumn();
$totalClientes  = $pdo->query("SELECT COUNT(*) FROM tblclientes")->fetchColumn();
$totalPendiente = $pdo->query("SELECT COALESCE(SUM(SaldoPendiente),0) FROM tblcuentaxcobrar WHERE Estado IN ('pendiente','parcial')")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TechStore POS · Dashboard</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body class="dashboard">
    <div class="app-layout">

        <?php include "sidebar.php"; ?>

        <main class="main-content">

            <!-- Header de la página -->
            <div class="header-pagina">
                <div>
                    <h1>Hola, <?php echo $_SESSION["usuario_nombre"]; ?> 👋</h1>
                    <p class="subtitulo-pagina">Aquí tienes un resumen de tu negocio hoy.</p>
                </div>
            </div>

            <!-- Tarjetas de estadísticas -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icono">📦</div>
                    <div class="stat-label">Productos</div>
                    <div class="stat-valor"><?php echo $totalProductos; ?></div>
                </div>

                <div class="stat-card gold">
                    <div class="stat-icono">🛒</div>
                    <div class="stat-label">Ventas hoy</div>
                    <div class="stat-valor"><?php echo $totalVentasHoy; ?></div>
                </div>

                <div class="stat-card purple">
                    <div class="stat-icono">👥</div>
                    <div class="stat-label">Clientes</div>
                    <div class="stat-valor"><?php echo $totalClientes; ?></div>
                </div>

                <div class="stat-card rose">
                    <div class="stat-icono">💰</div>
                    <div class="stat-label">Por cobrar</div>
                    <div class="stat-valor">Q<?php echo number_format($totalPendiente, 2); ?></div>
                </div>
            </div>

            <!-- Panel de bienvenida -->
            <div class="panel">
                <h3>Bienvenido a TechStore POS Retail</h3>
                <p style="color:#5E7488; line-height:1.7;">
                    Desde aquí puedes gestionar tus <strong>productos</strong>, registrar <strong>ventas</strong> y <strong>compras</strong>,
                    controlar tu <strong>inventario (Kardex)</strong> y llevar el seguimiento de tus <strong>clientes</strong> y <strong>cuentas por cobrar</strong>.
                </p>
                <p style="color:#5E7488; line-height:1.7; margin-top:12px;">
                    Usa el menú lateral para navegar entre módulos. Empieza por agregar productos al catálogo.
                </p>
            </div>

        </main>

    </div>
</body>
</html>