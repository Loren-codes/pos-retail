<?php
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../modelos/Cliente.php";
$modeloCliente = new Cliente();

$busqueda = $_GET["buscar"] ?? "";
if ($busqueda !== "") {
    $clientes = $modeloCliente->buscar($busqueda);
} else {
    $clientes = $modeloCliente->listar();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TechStore POS · Clientes</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body class="dashboard">
    <div class="app-layout">

        <?php include "sidebar.php"; ?>

        <main class="main-content">

            <div class="header-pagina">
                <div>
                    <h1>Clientes 👥</h1>
                    <p class="subtitulo-pagina">Administra tu cartera de clientes y créditos.</p>
                </div>
            </div>

            <div class="barra-acciones">
                <form method="GET" class="buscador">
                    <input type="text" name="buscar" placeholder="Buscar por nombre o NIT..."
                           value="<?php echo htmlspecialchars($busqueda); ?>" autocomplete="off">
                </form>
                <a href="cliente_form.php" class="btn btn-primario">➕ Nuevo cliente</a>
            </div>

            <div class="tabla-contenedor">
                <table class="tabla">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>NIT</th>
                            <th>Días de crédito</th>
                            <th>Límite de crédito</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($clientes) > 0): ?>
                            <?php foreach ($clientes as $c): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($c["Nombre"]); ?></strong></td>
                                    <td><?php echo htmlspecialchars($c["Nit"] ?: "—"); ?></td>
                                    <td><?php echo $c["DiasCredito"]; ?> días</td>
                                    <td>Q<?php echo number_format($c["LimiteCredito"], 2); ?></td>
                                    <td>
                                        <div class="acciones-fila">
                                            <a href="cliente_form.php?id=<?php echo $c["Id"]; ?>"
                                               class="btn-icono editar" title="Editar">✏️</a>
                                            <a href="../controladores/ClienteControlador.php?accion=eliminar&id=<?php echo $c["Id"]; ?>"
                                               class="btn-icono eliminar" title="Eliminar"
                                               onclick="return confirm('¿Seguro que deseas eliminar este cliente?');">🗑️</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5">
                                    <div class="sin-resultados">
                                        <div class="icono-grande">👥</div>
                                        <p>No hay clientes registrados todavía.</p>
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
                if ($m == "creado") echo "Cliente creado correctamente";
                elseif ($m == "actualizado") echo "Cliente actualizado correctamente";
                elseif ($m == "eliminado") echo "Cliente eliminado correctamente";
            ?>
        </div>
        <script>setTimeout(() => document.getElementById('toast')?.remove(), 3500);</script>
    <?php endif; ?>

</body>
</html>