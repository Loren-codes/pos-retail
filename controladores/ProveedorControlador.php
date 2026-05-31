<?php
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: ../vistas/login.php");
    exit;
}

require_once __DIR__ . "/../modelos/Proveedor.php";

$modeloProveedor = new Proveedor();
$accion = $_POST["accion"] ?? $_GET["accion"] ?? "";

switch ($accion) {

    case "crear":
        $nombre   = trim($_POST["nombre"]);
        $telefono = trim($_POST["telefono"]);
        $correo   = trim($_POST["correo"]);

        $modeloProveedor->crear($nombre, $telefono, $correo);
        header("Location: ../vistas/proveedores.php?msg=creado");
        exit;

    case "actualizar":
        $id       = (int)$_POST["id"];
        $nombre   = trim($_POST["nombre"]);
        $telefono = trim($_POST["telefono"]);
        $correo   = trim($_POST["correo"]);

        $modeloProveedor->actualizar($id, $nombre, $telefono, $correo);
        header("Location: ../vistas/proveedores.php?msg=actualizado");
        exit;

    case "eliminar":
        $id = (int)$_GET["id"];
        $modeloProveedor->eliminar($id);
        header("Location: ../vistas/proveedores.php?msg=eliminado");
        exit;

    default:
        header("Location: ../vistas/proveedores.php");
        exit;
}
?>