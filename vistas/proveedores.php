<?php
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../modelos/Proveedor.php";
$modeloProveedor = new Proveedor();

$busqueda = $_GET["buscar"] ?? "";
if ($busqueda !== "") {
    $proveedores = $modeloProveedor->buscar($busqueda);
} else {
    $proveedores = $modeloProveedor->listar();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TechStore POS · Proveedores</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body class="dashboard">
    <div class="app-layout">

        <?php include "sidebar.php"; ?>

        <main class="main-content">

            <div class="header-pagina">
                <div>
                    <h1>Proveedores 🏢</h1>
                    <p class="subtitulo-pagina">Administra los proveedores de tu inventario.</p>
                </div>
            </div>

            <div class="barra-acciones">
                <form method="GET" class="buscador">
                    <input type="text" name="buscar" placeholder="Buscar por nombre, teléfono o correo..."
                           value="<?php echo htmlspecialchars($busqueda); ?>" autocomplete="off">
                </form>
                <a href="proveedor_form.php" class="btn btn-primario">➕ Nuevo proveedor</a>
            </div>

            <div class="tabla-contenedor">
                <table class="tabla">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Teléfono</th>
                            <th>Correo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($proveedores) > 0): ?>
                            <?php foreach ($proveedores as $p): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($p["Nombre"]); ?></strong></td>
                                    <td><?php echo htmlspecialchars($p["Telefono"] ?: "—"); ?></td>
                                    <td><?php echo htmlspecialchars($p["Correo"] ?: "—"); ?></td>
                                    <td>
                                        <div class="acciones-fila">
                                            <a href="proveedor_form.php?id=<?php echo $p["Id"]; ?>"
                                               class="btn-icono editar" title="Editar">✏️</a>
                                            <a href="../controladores/ProveedorControlador.php?accion=eliminar&id=<?php echo $p["Id"]; ?>"
                                               class="btn-icono eliminar" title="Eliminar"
                                               onclick="return confirm('¿Seguro que deseas eliminar este proveedor?');">🗑️</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4">
                                    <div class="sin-resultados">
                                        <div class="icono-grande">🏢</div>
                                        <p>No hay proveedores registrados todavía.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </main>
    </div>

    <?php if (isset($_GET["msg"])): ?>
        <div class="toast" id="toast">
            ✅
            <?php
                $m = $_GET["msg"];
                if ($m == "creado") echo "Proveedor creado correctamente";
                elseif ($m == "actualizado") echo "Proveedor actualizado correctamente";
                elseif ($m == "eliminado") echo "Proveedor eliminado correctamente";
            ?>
        </div>
        <script>setTimeout(() => document.getElementById('toast')?.remove(), 3500);</script>
    <?php endif; ?>

</body>
</html>