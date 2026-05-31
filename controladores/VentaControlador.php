<?php
session_start();

// Seguridad
if (!isset($_SESSION["usuario_id"])) {
    header("Location: ../vistas/login.php");
    exit;
}

require_once __DIR__ . "/../modelos/Venta.php";

$modeloVenta = new Venta();
$accion = $_POST["accion"] ?? "";

if ($accion === "registrar") {

    // 1. Recibimos el carrito (viene como texto JSON desde la pantalla)
    $itemsJson = $_POST["items"] ?? "[]";
    $items = json_decode($itemsJson, true);

    // 2. Validamos que el carrito no esté vacío
    if (!is_array($items) || count($items) === 0) {
        header("Location: ../vistas/ventas.php?error=vacio");
        exit;
    }

    // 3. Recogemos los demás datos
    $idCliente = !empty($_POST["cliente"]) ? (int)$_POST["cliente"] : null;
    $idUsuario = $_SESSION["usuario_id"];
    $descuento = !empty($_POST["descuento"]) ? (float)$_POST["descuento"] : 0;
    $formaPago = $_POST["formaPago"] ?? "contado";

    // 4. Si es a crédito, debe haber cliente
    if ($formaPago === "credito" && !$idCliente) {
        header("Location: ../vistas/ventas.php?error=credito_sin_cliente");
        exit;
    }

    // 5. Registramos la venta
    $idVenta = $modeloVenta->registrar($idCliente, $idUsuario, $items, $descuento, $formaPago);

    if ($idVenta) {
        // Éxito: vamos al comprobante
        header("Location: ../vistas/comprobante.php?id=" . $idVenta);
        exit;
    } else {
        header("Location: ../vistas/ventas.php?error=fallo");
        exit;
    }
}

// Si no hay acción válida
header("Location: ../vistas/ventas.php");
exit;
?>