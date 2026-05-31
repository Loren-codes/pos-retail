<?php
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: ../vistas/login.php");
    exit;
}

require_once __DIR__ . "/../modelos/Cliente.php";

$modeloCliente = new Cliente();
$accion = $_POST["accion"] ?? $_GET["accion"] ?? "";

switch ($accion) {

    case "crear":
        $nombre        = trim($_POST["nombre"]);
        $nit           = trim($_POST["nit"]);
        $diasCredito   = (int)($_POST["diasCredito"] ?? 0);
        $limiteCredito = (float)($_POST["limiteCredito"] ?? 0);

        $modeloCliente->crear($nombre, $nit, $diasCredito, $limiteCredito);
        header("Location: ../vistas/clientes.php?msg=creado");
        exit;

    case "actualizar":
        $id            = (int)$_POST["id"];
        $nombre        = trim($_POST["nombre"]);
        $nit           = trim($_POST["nit"]);
        $diasCredito   = (int)($_POST["diasCredito"] ?? 0);
        $limiteCredito = (float)($_POST["limiteCredito"] ?? 0);

        $modeloCliente->actualizar($id, $nombre, $nit, $diasCredito, $limiteCredito);
        header("Location: ../vistas/clientes.php?msg=actualizado");
        exit;

    case "eliminar":
        $id = (int)$_GET["id"];
        $modeloCliente->eliminar($id);
        header("Location: ../vistas/clientes.php?msg=eliminado");
        exit;

    default:
        header("Location: ../vistas/clientes.php");
        exit;
}
?>