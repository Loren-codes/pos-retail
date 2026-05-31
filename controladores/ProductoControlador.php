<?php
session_start();

// Seguridad: solo usuarios con sesión activa
if (!isset($_SESSION["usuario_id"])) {
    header("Location: ../vistas/login.php");
    exit;
}

require_once __DIR__ . "/../modelos/Producto.php";

$modeloProducto = new Producto();

// Detectamos qué acción se pidió
$accion = $_POST["accion"] ?? $_GET["accion"] ?? "";

switch ($accion) {

    // ----- CREAR -----
    case "crear":
        $nombre     = trim($_POST["nombre"]);
        $marca      = trim($_POST["marca"]);
        $existencia = (int)$_POST["existencia"];
        $costo      = (float)$_POST["costo"];
        $venta      = (float)$_POST["venta"];

        $modeloProducto->crear($nombre, $marca, $existencia, $costo, $venta);
        header("Location: ../vistas/productos.php?msg=creado");
        exit;

    // ----- ACTUALIZAR -----
    case "actualizar":
        $id         = (int)$_POST["id"];
        $nombre     = trim($_POST["nombre"]);
        $marca      = trim($_POST["marca"]);
        $existencia = (int)$_POST["existencia"];
        $costo      = (float)$_POST["costo"];
        $venta      = (float)$_POST["venta"];

        $modeloProducto->actualizar($id, $nombre, $marca, $existencia, $costo, $venta);
        header("Location: ../vistas/productos.php?msg=actualizado");
        exit;

    // ----- ELIMINAR -----
    case "eliminar":
        $id = (int)$_GET["id"];
        $modeloProducto->eliminar($id);
        header("Location: ../vistas/productos.php?msg=eliminado");
        exit;

    // ----- ACCIÓN NO VÁLIDA -----
    default:
        header("Location: ../vistas/productos.php");
        exit;
}
?>