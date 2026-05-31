<?php
session_start();

// Seguridad
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../modelos/Producto.php";
$modeloProducto = new Producto();

// Si hay búsqueda, filtramos; si no, listamos todo
$busqueda = $_GET["buscar"] ?? "";
if ($busqueda !== "") {
    $productos = $modeloProducto->buscar($busqueda);
} else {
    $productos = $modeloProducto->listar();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TechStore POS · Productos</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body class="dashboard">
    <div class="app-layout">

        <?php include "sidebar.php"; ?>

        <main class="main-content">

            <!-- Header -->
            <div class="header-pagina">
                <div>
                    <h1>Productos 📦</h1>
                    <p class="subtitulo-pagina">Gestiona el catálogo de tu inventario.</p>
                </div>
            </div>

            <!-- Barra de acciones: buscador + botón nuevo -->
            <div class="barra-acciones">
                <form method="GET" class="buscador">
                    <input type="text" name="buscar" placeholder="Buscar por nombre o marca..."
                           value="<?php echo htmlspecialchars($busqueda); ?>" autocomplete="off">
                </form>
                <a href="producto_form.php" class="btn btn-primario">➕ Nuevo producto</a>
            </div>

            <!-- Tabla de productos -->
            <div class="tabla-contenedor">
                <table class="tabla">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Marca</th>
                            <th>Existencia</th>
                            <th>Costo</th>
                            <th>Precio venta</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($productos) > 0): ?>
                            <?php foreach ($productos as $p): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($p["Nombre"]); ?></strong></td>
                                    <td><?php echo htmlspecialchars($p["Marca"]); ?></td>
                                    <td>
                                        <?php
                                            $ex = (int)$p["Existencia"];
                                            if ($ex == 0) {
                                                echo '<span class="chip-stock agotado">Agotado</span>';
                                            } elseif ($ex <= 5) {
                                                echo '<span class="chip-stock bajo">'.$ex.' (bajo)</span>';
                                            } else {
                                                echo '<span class="chip-stock ok">'.$ex.'</span>';
                                            }
                                        ?>
                                    </td>
                                    <td>Q<?php echo number_format($p["Costo"], 2); ?></td>
                                    <td>Q<?php echo number_format($p["Venta"], 2); ?></td>
                                    <td>
                                        <div class="acciones-fila">
                                            <a href="producto_form.php?id=<?php echo $p["Id"]; ?>"
                                               class="btn-icono editar" title="Editar">✏️</a>
                                            <a href="../controladores/ProductoControlador.php?accion=eliminar&id=<?php echo $p["Id"]; ?>"
                                               class="btn-icono eliminar" title="Eliminar"
                                               onclick="return confirm('¿Seguro que deseas eliminar este producto?');">🗑️</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6">
                                    <div class="sin-resultados">
                                        <div class="icono-grande">📦</div>
                                        <p>No hay productos registrados todavía.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </main>
    </div>

    <!-- Notificaciones toast -->
    <?php if (isset($_GET["msg"])): ?>
        <div class="toast" id="toast">
            ✅
            <?php
                $m = $_GET["msg"];
                if ($m == "creado") echo "Producto creado correctamente";
                elseif ($m == "actualizado") echo "Producto actualizado correctamente";
                elseif ($m == "eliminado") echo "Producto eliminado correctamente";
            ?>
        </div>
        <script>
            setTimeout(() => {
                const t = document.getElementById('toast');
                if (t) t.remove();
            }, 3500);
        </script>
    <?php endif; ?>

</body>
</html>