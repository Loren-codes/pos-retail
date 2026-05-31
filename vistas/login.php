<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechStore POS · Iniciar sesión</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
    <div class="contenedor">

        <!-- Lado izquierdo: marca -->
        <div class="panel-marca">
            <img src="../img/logo.png" alt="TechStore POS Retail">
            <div class="eslogan">Innovación y control</div>
            <p>Sistema de punto de venta para gestionar tus ventas, compras, inventario y reportes en un solo lugar.</p>
            <div class="chips">
                <span class="chip">Seguridad</span>
                <span class="chip">Ventas</span>
                <span class="chip">Compras</span>
                <span class="chip">Kardex</span>
            </div>
        </div>

        <!-- Lado derecho: formulario -->
        <div class="panel-form">
            <h2>Iniciar sesión</h2>
            <p class="subtitulo">Ingresa tus credenciales para continuar</p>
            <?php if (isset($_GET["error"])): ?>
                <div class="mensaje-error">Correo o contraseña incorrectos. Intenta de nuevo.</div>
            <?php endif; ?>

            <form action="../controladores/LoginControlador.php" method="POST">
                <div class="campo">
                    <label for="correo">Correo electrónico</label>
                    <input type="email" id="correo" name="correo" placeholder="tucorreo@techstore.com" required>
                </div>

                <div class="campo">
                    <label for="clave">Contraseña</label>
                    <input type="password" id="clave" name="clave" placeholder="••••••••" required>
                </div>

                <button type="submit" class="boton">Ingresar</button>
            </form>
        </div>

    </div>
</body>
</html>