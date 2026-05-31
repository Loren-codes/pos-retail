<?php
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../modelos/Proveedor.php";
$modeloProveedor = new Proveedor();

$editando = false;
$proveedor = [
    "Id" => "",
    "Nombre" => "",
    "Telefono" => "",
    "Correo" => ""
];

if (isset($_GET["id"])) {
    $datos = $modeloProveedor->obtenerPorId((int)$_GET["id"]);
    if ($datos) {
        $proveedor = $datos;
        $editando = true;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TechStore POS · <?php echo $editando ? "Editar" : "Nuevo"; ?> proveedor</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body class="dashboard">
    <div class="app-layout">

        <?php include "sidebar.php"; ?>

        <main class="main-content">

            <div class="header-pagina">
                <div>
                    <h1><?php echo $editando ? "✏️ Editar proveedor" : "➕ Nuevo proveedor"; ?></h1>
                    <p class="subtitulo-pagina">
                        <?php echo $editando ? "Modifica los datos del proveedor." : "Completa los datos para registrar un nuevo proveedor."; ?>
                    </p>
                </div>
            </div>

            <div class="panel form-pro">
                <form action="../controladores/ProveedorControlador.php" method="POST">

                    <input type="hidden" name="accion" value="<?php echo $editando ? "actualizar" : "crear"; ?>">
                    <?php if ($editando): ?>
                        <input type="hidden" name="id" value="<?php echo $proveedor["Id"]; ?>">
                    <?php endif; ?>

                    <div class="form-grid">
                        <div class="campo full">
                            <label for="nombre">Nombre del proveedor *</label>
                            <input type="text" id="nombre" name="nombre" required
                                   value="<?php echo htmlspecialchars($proveedor["Nombre"]); ?>"
                                   placeholder="Ej. Distribuidora Tech S.A.">
                        </div>

                        <div class="campo">
                            <label for="telefono">Teléfono</label>
                            <input type="text" id="telefono" name="telefono"
                                   value="<?php echo htmlspecialchars($proveedor["Telefono"]); ?>"
                                   placeholder="Ej. 2222-3333">
                        </div>

                        <div class="campo">
                            <label for="correo">Correo electrónico</label>
                            <input type="email" id="correo" name="correo"
                                   value="<?php echo htmlspecialchars($proveedor["Correo"]); ?>"
                                   placeholder="ventas@proveedor.com">
                        </div>
                    </div>

                    <div class="form-acciones">
                        <a href="proveedores.php" class="btn btn-secundario">Cancelar</a>
                        <button type="submit" class="btn btn-primario">
                            <?php echo $editando ? "💾 Guardar cambios" : "✅ Crear proveedor"; ?>
                        </button>
                    </div>

                </form>
            </div>

        </main>
    </div>
</body>
</html>