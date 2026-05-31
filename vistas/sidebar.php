<?php
// Obtenemos la inicial del usuario para el avatar
$inicialUsuario = strtoupper(substr($_SESSION["usuario_nombre"] ?? "U", 0, 1));

// Detectamos qué página está activa para resaltarla en el menú
$paginaActual = basename($_SERVER["PHP_SELF"]);
?>
<aside class="sidebar">
    <!-- Logo arriba -->
    <div class="sidebar-logo">
        <img src="../img/logo.png" alt="TechStore POS Retail">
    </div>

    <!-- Menú de navegación -->
    <nav class="sidebar-menu">
        <div class="titulo-seccion">Principal</div>

        <a href="inicio.php" class="<?php echo ($paginaActual == 'inicio.php') ? 'activo' : ''; ?>">
            <span class="icono">🏠</span> Inicio
        </a>

        <div class="titulo-seccion">Operaciones</div>

        <a href="productos.php" class="<?php echo ($paginaActual == 'productos.php') ? 'activo' : ''; ?>">
            <span class="icono">📦</span> Productos
        </a>

        <a href="ventas.php" class="<?php echo ($paginaActual == 'ventas.php') ? 'activo' : ''; ?>">
            <span class="icono">🛒</span> Ventas
        </a>

        <a href="compras.php" class="<?php echo ($paginaActual == 'compras.php') ? 'activo' : ''; ?>">
            <span class="icono">🚚</span> Compras
        </a>

        <div class="titulo-seccion">Catálogos</div>

        <a href="clientes.php" class="<?php echo ($paginaActual == 'clientes.php') ? 'activo' : ''; ?>">
            <span class="icono">👥</span> Clientes
        </a>

        <a href="proveedores.php" class="<?php echo ($paginaActual == 'proveedores.php') ? 'activo' : ''; ?>">
            <span class="icono">🏢</span> Proveedores
        </a>

        <div class="titulo-seccion">Reportes</div>

        <a href="kardex.php" class="<?php echo ($paginaActual == 'kardex.php') ? 'activo' : ''; ?>">
            <span class="icono">📊</span> Kardex
        </a>
    </nav>

    <!-- Usuario abajo -->
    <div class="sidebar-footer">
        <div class="avatar"><?php echo $inicialUsuario; ?></div>
        <div class="info-usuario">
            <div class="nombre"><?php echo $_SESSION["usuario_nombre"] ?? "Usuario"; ?></div>
            <div class="rol">Administrador</div>
        </div>
        <a href="../controladores/LogoutControlador.php" class="btn-logout" title="Cerrar sesión">⏻</a>
    </div>
</aside>