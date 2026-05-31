<?php
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: ../vistas/login.php");
    exit;
}

require_once __DIR__ . "/../modelos/Compra.php";

$modeloCompra = new Compra();
$accion = $_POST["accion"] ?? "";

if ($accion === "registrar") {

    // 1. Recibimos el carrito (viene como JSON desde la pantalla)
    $itemsJson = $_POST["items"] ?? "[]";
    $items = json_decode($itemsJson, true);

    // 2. Validamos que no esté vacío
    if (!is_array($items) || count($items) === 0) {
        header("Location: ../vistas/compras.php?error=vacio");
        exit;
    }

    // 3. Validamos proveedor
    $idProveedor = !empty($_POST["proveedor"]) ? (int)$_POST["proveedor"] : null;
    if (!$idProveedor) {
        header("Location: ../vistas/compras.php?error=sin_proveedor");
        exit;
    }

    // 4. Registramos la compra
    $idCompra = $modeloCompra->registrar($idProveedor, $items);

    if ($idCompra) {
        header("Location: ../vistas/compra_comprobante.php?id=" . $idCompra);
        exit;
    } else {
        header("Location: ../vistas/compras.php?error=fallo");
        exit;
    }
}

header("Location: ../vistas/compras.php");
exit;
?>