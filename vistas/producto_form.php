<?php
session_start();

// Seguridad
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../modelos/Producto.php";
$modeloProducto = new Producto();

// ¿Venimos a EDITAR? (si llega un id) o a CREAR (sin id)
$editando = false;
$producto = [
    "Id" => "",
    "Nombre" => "",
    "Marca" => "",
    "Existencia" => "",
    "Costo" => "",
    "Venta" => ""
];

if (isset($_GET["id"])) {
    $datos = $modeloProducto->obtenerPorId((int)$_GET["id"]);
    if ($datos) {
        $producto = $datos;
        $editando = true;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TechStore POS · <?php echo $editando ? "Editar" : "Nuevo"; ?> producto</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body class="dashboard">
    <div class="app-layout">

        <?php include "sidebar.php"; ?>

        <main class="main-content">

            <!-- Header -->
            <div class="header-pagina">
                <div>
                    <h1><?php echo $editando ? "✏️ Editar producto" : "➕ Nuevo producto"; ?></h1>
                    <p class="subtitulo-pagina">
                        <?php echo $editando ? "Modifica los datos del producto." : "Completa los datos para agregar un producto al catálogo."; ?>
                    </p>
                </div>
            </div>

            <!-- Formulario -->
            <div class="panel form-pro">
                <form action="../controladores/ProductoControlador.php" method="POST">

                    <!-- Acción oculta: crear o actualizar -->
                    <input type="hidden" name="accion" value="<?php echo $editando ? "actualizar" : "crear"; ?>">
                    <?php if ($editando): ?>
                        <input type="hidden" name="id" value="<?php echo $producto["Id"]; ?>">
                    <?php endif; ?>

                    <div class="form-grid">
                        <div class="campo full">
                            <label for="nombre">Nombre del producto *</label>
                            <input type="text" id="nombre" name="nombre" required
                                   value="<?php echo htmlspecialchars($producto["Nombre"]); ?>"
                                   placeholder="Ej. Laptop HP Pavilion 15">
                        </div>

                        <div class="campo full">
                            <label for="marca">Marca</label>
                            <input type="text" id="marca" name="marca"
                                   value="<?php echo htmlspecialchars($producto["Marca"]); ?>"
                                   placeholder="Ej. HP">
                        </div>

                        <div class="campo">
                            <label for="existencia">Existencia (cantidad) *</label>
                            <input type="number" id="existencia" name="existencia" required min="0"
                                   value="<?php echo htmlspecialchars($producto["Existencia"]); ?>"
                                   placeholder="0">
                        </div>

                        <div class="campo">
                            <label for="costo">Costo (Q) *</label>
                            <input type="number" id="costo" name="costo" required min="0" step="0.01"
                                   value="<?php echo htmlspecialchars($producto["Costo"]); ?>"
                                   placeholder="0.00">
                        </div>

                        <div class="campo">
                            <label for="venta">Precio de venta (Q) *</label>
                            <input type="number" id="venta" name="venta" required min="0" step="0.01"
                                   value="<?php echo htmlspecialchars($producto["Venta"]); ?>"
                                   placeholder="0.00">
                        </div>
                    </div>

                    <div class="form-acciones">
                        <a href="productos.php" class="btn btn-secundario">Cancelar</a>
                        <button type="submit" class="btn btn-primario">
                            <?php echo $editando ? "💾 Guardar cambios" : "✅ Crear producto"; ?>
                        </button>
                    </div>

                </form>
            </div>

        </main>
    </div>
</body>
</html>