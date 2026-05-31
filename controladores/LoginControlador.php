<?php
session_start();
require_once __DIR__ . "/../modelos/Usuario.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $correo = trim($_POST["correo"]);
    $clave  = $_POST["clave"];

    $modeloUsuario = new Usuario();
    $usuario = $modeloUsuario->verificarLogin($correo, $clave);

    if ($usuario) {
        $_SESSION["usuario_id"]     = $usuario["Id"];
        $_SESSION["usuario_nombre"] = $usuario["Nombre"];
        $_SESSION["usuario_rol"]    = $usuario["RolId"];

        header("Location: ../vistas/inicio.php");
        exit;
    } else {
        header("Location: ../vistas/login.php?error=1");
        exit;
    }
}
?>