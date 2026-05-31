<?php
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../modelos/Producto.php";
require_once __DIR__ . "/../config/Conexion.php";

$modeloProducto = new Producto();
$productos = $modeloProducto->listar();

// Traemos los clientes para el select
$conexion = new Conexion();
$pdo = $conexion->conectar();
$clientes = $pdo->query("SELECT Id, Nombre FROM tblclientes ORDER BY Nombre")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TechStore POS · Nueva Venta</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body class="dashboard">
    <div class="app-layout">

        <?php include "sidebar.php"; ?>

        <main class="main-content">

            <div class="header-pagina">
                <div>
                    <h1>Nueva Venta 🛒</h1>
                    <p class="subtitulo-pagina">Selecciona productos para agregarlos al carrito.</p>
                </div>
                <a href="ventas_lista.php" class="btn btn-secundario">📋 Ver ventas</a>
            </div>

            <div class="venta-layout">

                <!-- IZQUIERDA: productos -->
                <div>
                    <div class="barra-acciones">
                        <div class="buscador">
                            <input type="text" id="buscarProducto" placeholder="Buscar producto..." autocomplete="off">
                        </div>
                    </div>

                    <div class="lista-productos-venta" id="listaProductos">
                        <?php foreach ($productos as $p): ?>
                            <?php $agotado = ((int)$p["Existencia"] <= 0); ?>
                            <div class="card-producto-venta <?php echo $agotado ? 'agotado' : ''; ?>"
                                 data-id="<?php echo $p["Id"]; ?>"
                                 data-nombre="<?php echo htmlspecialchars($p["Nombre"]); ?>"
                                 data-precio="<?php echo $p["Venta"]; ?>"
                                 data-stock="<?php echo $p["Existencia"]; ?>"
                                 <?php echo $agotado ? '' : 'onclick="agregarAlCarrito(this)"'; ?>>
                                <div class="nombre-prod"><?php echo htmlspecialchars($p["Nombre"]); ?></div>
                                <div class="marca-prod"><?php echo htmlspecialchars($p["Marca"]); ?></div>
                                <div class="precio-prod">Q<?php echo number_format($p["Venta"], 2); ?></div>
                                <div class="stock-prod">
                                    <?php echo $agotado ? '❌ Agotado' : 'Stock: ' . $p["Existencia"]; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- DERECHA: carrito -->
                <div class="carrito-panel">
                    <h3>Carrito <span id="contadorItems" style="font-size:13px;color:#5E7488;">0 items</span></h3>

                    <div class="carrito-items" id="carritoItems">
                        <div class="carrito-vacio" id="carritoVacio">
                            🛒<br>El carrito está vacío.<br>Haz clic en un producto.
                        </div>
                    </div>

                    <div class="carrito-config">
                        <label>Cliente (opcional)</label>
                        <select id="cliente">
                            <option value="">Cliente general</option>
                            <?php foreach ($clientes as $c): ?>
                                <option value="<?php echo $c["Id"]; ?>"><?php echo htmlspecialchars($c["Nombre"]); ?></option>
                            <?php endforeach; ?>
                        </select>

                        <label>Forma de pago</label>
                        <select id="formaPago">
                            <option value="contado">Contado</option>
                            <option value="tarjeta">Tarjeta</option>
                            <option value="credito">Crédito</option>
                        </select>

                        <label>Descuento (Q)</label>
                        <input type="number" id="descuento" value="0" min="0" step="0.01" oninput="calcularTotales()">
                    </div>

                    <div class="carrito-totales">
                        <div class="total-fila"><span>Subtotal</span><span id="subtotalTxt">Q0.00</span></div>
                        <div class="total-fila"><span>Descuento</span><span id="descuentoTxt">Q0.00</span></div>
                        <div class="total-fila grande"><span>Total</span><span id="totalTxt">Q0.00</span></div>
                    </div>

                    <!-- Formulario oculto que envía la venta -->
                    <form action="../controladores/VentaControlador.php" method="POST" id="formVenta">
                        <input type="hidden" name="accion" value="registrar">
                        <input type="hidden" name="items" id="inputItems">
                        <input type="hidden" name="cliente" id="inputCliente">
                        <input type="hidden" name="formaPago" id="inputFormaPago">
                        <input type="hidden" name="descuento" id="inputDescuento">
                        <button type="button" class="btn btn-primario btn-full" onclick="registrarVenta()">
                            💳 Registrar venta
                        </button>
                    </form>
                </div>

            </div>
        </main>
    </div>

    <script>
        let carrito = [];

        function agregarAlCarrito(card) {
            const id = card.dataset.id;
            const nombre = card.dataset.nombre;
            const precio = parseFloat(card.dataset.precio);
            const stock = parseInt(card.dataset.stock);

            const existente = carrito.find(item => item.id === id);
            if (existente) {
                if (existente.cantidad < stock) {
                    existente.cantidad++;
                } else {
                    alert("No hay más stock de este producto.");
                }
            } else {
                carrito.push({ id, nombre, precio, cantidad: 1, stock });
            }
            renderizarCarrito();
        }

        function cambiarCantidad(id, delta) {
            const item = carrito.find(i => i.id === id);
            if (!item) return;
            const nueva = item.cantidad + delta;
            if (nueva <= 0) {
                carrito = carrito.filter(i => i.id !== id);
            } else if (nueva <= item.stock) {
                item.cantidad = nueva;
            } else {
                alert("No hay más stock disponible.");
            }
            renderizarCarrito();
        }

        function quitarItem(id) {
            carrito = carrito.filter(i => i.id !== id);
            renderizarCarrito();
        }

        function renderizarCarrito() {
            const cont = document.getElementById('carritoItems');
            const vacio = document.getElementById('carritoVacio');
            document.getElementById('contadorItems').textContent = carrito.length + ' items';

            if (carrito.length === 0) {
                cont.innerHTML = '<div class="carrito-vacio" id="carritoVacio">🛒<br>El carrito está vacío.<br>Haz clic en un producto.</div>';
                calcularTotales();
                return;
            }

            let html = '';
            carrito.forEach(item => {
                html += `
                    <div class="carrito-item">
                        <div class="item-info">
                            <div class="item-nombre">${item.nombre}</div>
                            <div class="item-precio">Q${item.precio.toFixed(2)} c/u</div>
                        </div>
                        <div class="item-cantidad">
                            <button class="btn-cant" onclick="cambiarCantidad('${item.id}', -1)">−</button>
                            <span class="cant-num">${item.cantidad}</span>
                            <button class="btn-cant" onclick="cambiarCantidad('${item.id}', 1)">+</button>
                        </div>
                        <button class="item-quitar" onclick="quitarItem('${item.id}')">🗑️</button>
                    </div>
                `;
            });
            cont.innerHTML = html;
            calcularTotales();
        }

        function calcularTotales() {
            let subtotal = 0;
            carrito.forEach(item => subtotal += item.precio * item.cantidad);
            let descuento = parseFloat(document.getElementById('descuento').value) || 0;
            let total = subtotal - descuento;
            if (total < 0) total = 0;

            document.getElementById('subtotalTxt').textContent = 'Q' + subtotal.toFixed(2);
            document.getElementById('descuentoTxt').textContent = 'Q' + descuento.toFixed(2);
            document.getElementById('totalTxt').textContent = 'Q' + total.toFixed(2);
        }

        function registrarVenta() {
            if (carrito.length === 0) {
                alert("Agrega al menos un producto al carrito.");
                return;
            }
            const formaPago = document.getElementById('formaPago').value;
            const cliente = document.getElementById('cliente').value;

            if (formaPago === 'credito' && !cliente) {
                alert("Para ventas a crédito debes seleccionar un cliente.");
                return;
            }

            // Pasamos los datos al formulario oculto
            document.getElementById('inputItems').value = JSON.stringify(carrito);
            document.getElementById('inputCliente').value = cliente;
            document.getElementById('inputFormaPago').value = formaPago;
            document.getElementById('inputDescuento').value = document.getElementById('descuento').value || 0;

            document.getElementById('formVenta').submit();
        }

        // Buscador en vivo
        document.getElementById('buscarProducto').addEventListener('input', function() {
            const texto = this.value.toLowerCase();
            document.querySelectorAll('.card-producto-venta').forEach(card => {
                const nombre = card.dataset.nombre.toLowerCase();
                card.style.display = nombre.includes(texto) ? '' : 'none';
            });
        });
    </script>

    <?php if (isset($_GET["error"])): ?>
        <div class="toast error" id="toast">
            ⚠️
            <?php
                $e = $_GET["error"];
                if ($e == "vacio") echo "El carrito estaba vacío";
                elseif ($e == "credito_sin_cliente") echo "Crédito requiere un cliente";
                else echo "No se pudo registrar la venta";
            ?>
        </div>
        <script>setTimeout(() => document.getElementById('toast')?.remove(), 3500);</script>
    <?php endif; ?>

</body>
</html>