<?php
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../modelos/Cliente.php";
$modeloCliente = new Cliente();

$editando = false;
$cliente = [
    "Id" => "",
    "Nombre" => "",
    "Nit" => "",
    "DiasCredito" => "0",
    "LimiteCredito" => "0"
];

if (isset($_GET["id"])) {
    $datos = $modeloCliente->obtenerPorId((int)$_GET["id"]);
    if ($datos) {
        $cliente = $datos;
        $editando = true;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TechStore POS · <?php echo $editando ? "Editar" : "Nuevo"; ?> cliente</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body class="dashboard">
    <div class="app-layout">

        <?php include "sidebar.php"; ?>

        <main class="main-content">

            <div class="header-pagina">
                <div>
                    <h1><?php echo $editando ? "✏️ Editar cliente" : "➕ Nuevo cliente"; ?></h1>
                    <p class="subtitulo-pagina">
                        <?php echo $editando ? "Modifica los datos del cliente." : "Completa los datos para registrar un nuevo cliente."; ?>
                    </p>
                </div>
            </div>

            <div class="panel form-pro">
                <form action="../controladores/ClienteControlador.php" method="POST">

                    <input type="hidden" name="accion" value="<?php echo $editando ? "actualizar" : "crear"; ?>">
                    <?php if ($editando): ?>
                        <input type="hidden" name="id" value="<?php echo $cliente["Id"]; ?>">
                    <?php endif; ?>

                    <div class="form-grid">
                        <div class="campo full">
                            <label for="nombre">Nombre del cliente *</label>
                            <input type="text" id="nombre" name="nombre" required
                                   value="<?php echo htmlspecialchars($cliente["Nombre"]); ?>"
                                   placeholder="Ej. Carlos Pérez">
                        </div>

                        <div class="campo full">
                            <label for="nit">NIT</label>
                            <input type="text" id="nit" name="nit"
                                   value="<?php echo htmlspecialchars($cliente["Nit"]); ?>"
                                   placeholder="Ej. 12345678-9 o CF">
                        </div>

                        <div class="campo">
                            <label for="diasCredito">Días de crédito</label>
                            <input type="number" id="diasCredito" name="diasCredito" min="0"
                                   value="<?php echo htmlspecialchars($cliente["DiasCredito"]); ?>"
                                   placeholder="0">
                        </div>

                        <div class="campo">
                            <label for="limiteCredito">Límite de crédito (Q)</label>
                            <input type="number" id="limiteCredito" name="limiteCredito" min="0" step="0.01"
                                   value="<?php echo htmlspecialchars($cliente["LimiteCredito"]); ?>"
                                   placeholder="0.00">
                        </div>
                    </div>

                    <div class="form-acciones">
                        <a href="clientes.php" class="btn btn-secundario">Cancelar</a>
                        <button type="submit" class="btn btn-primario">
                            <?php echo $editando ? "💾 Guardar cambios" : "✅ Crear cliente"; ?>
                        </button>
                    </div>

                </form>
            </div>

        </main>
    </div>
</body>
</html>