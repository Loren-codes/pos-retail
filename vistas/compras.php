<?php
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../modelos/Producto.php";
require_once __DIR__ . "/../modelos/Proveedor.php";

$modeloProducto = new Producto();
$modeloProveedor = new Proveedor();

$productos = $modeloProducto->listar();
$proveedores = $modeloProveedor->listar();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TechStore POS · Nueva Compra</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body class="dashboard">
    <div class="app-layout">

        <?php include "sidebar.php"; ?>

        <main class="main-content">

            <div class="header-pagina">
                <div>
                    <h1>Nueva Compra 🚚</h1>
                    <p class="subtitulo-pagina">Registra compras a tus proveedores y actualiza el inventario.</p>
                </div>
                <a href="compras_lista.php" class="btn btn-secundario">📋 Ver compras</a>
            </div>

            <div class="venta-layout">

                <!-- IZQUIERDA: productos para comprar -->
                <div>
                    <div class="barra-acciones">
                        <div class="buscador">
                            <input type="text" id="buscarProducto" placeholder="Buscar producto..." autocomplete="off">
                        </div>
                    </div>

                    <div class="lista-productos-venta" id="listaProductos">
                        <?php foreach ($productos as $p): ?>
                            <div class="card-producto-venta"
                                 data-id="<?php echo $p["Id"]; ?>"
                                 data-nombre="<?php echo htmlspecialchars($p["Nombre"]); ?>"
                                 data-costo="<?php echo $p["Costo"]; ?>"
                                 onclick="agregarAlCarrito(this)">
                                <div class="nombre-prod"><?php echo htmlspecialchars($p["Nombre"]); ?></div>
                                <div class="marca-prod"><?php echo htmlspecialchars($p["Marca"]); ?></div>
                                <div class="precio-prod">Q<?php echo number_format($p["Costo"], 2); ?></div>
                                <div class="stock-prod">Stock actual: <?php echo $p["Existencia"]; ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- DERECHA: carrito de compra -->
                <div class="carrito-panel">
                    <h3>Compra <span id="contadorItems" style="font-size:13px;color:#5E7488;">0 items</span></h3>

                    <div class="carrito-items" id="carritoItems">
                        <div class="carrito-vacio" id="carritoVacio">
                            🚚<br>Sin productos seleccionados.<br>Haz clic en un producto.
                        </div>
                    </div>

                    <div class="carrito-config">
                        <label>Proveedor *</label>
                        <select id="proveedor" required>
                            <option value="">— Selecciona un proveedor —</option>
                            <?php foreach ($proveedores as $pv): ?>
                                <option value="<?php echo $pv["Id"]; ?>"><?php echo htmlspecialchars($pv["Nombre"]); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="carrito-totales">
                        <div class="total-fila grande"><span>Total compra</span><span id="totalTxt">Q0.00</span></div>
                    </div>

                    <form action="../controladores/CompraControlador.php" method="POST" id="formCompra">
                        <input type="hidden" name="accion" value="registrar">
                        <input type="hidden" name="items" id="inputItems">
                        <input type="hidden" name="proveedor" id="inputProveedor">
                        <button type="button" class="btn btn-primario btn-full" onclick="registrarCompra()">
                            📦 Registrar compra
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
            const costo = parseFloat(card.dataset.costo);

            const existente = carrito.find(item => item.id === id);
            if (existente) {
                existente.cantidad++;
            } else {
                carrito.push({ id, nombre, costo, cantidad: 1 });
            }
            renderizarCarrito();
        }

        function cambiarCantidad(id, delta) {
            const item = carrito.find(i => i.id === id);
            if (!item) return;
            const nueva = item.cantidad + delta;
            if (nueva <= 0) {
                carrito = carrito.filter(i => i.id !== id);
            } else {
                item.cantidad = nueva;
            }
            renderizarCarrito();
        }

        function cambiarCosto(id, nuevoCosto) {
            const item = carrito.find(i => i.id === id);
            if (!item) return;
            const valor = parseFloat(nuevoCosto);
            if (!isNaN(valor) && valor >= 0) {
                item.costo = valor;
                calcularTotal();
            }
        }

        function quitarItem(id) {
            carrito = carrito.filter(i => i.id !== id);
            renderizarCarrito();
        }

        function renderizarCarrito() {
            const cont = document.getElementById('carritoItems');
            document.getElementById('contadorItems').textContent = carrito.length + ' items';

            if (carrito.length === 0) {
                cont.innerHTML = '<div class="carrito-vacio">🚚<br>Sin productos seleccionados.<br>Haz clic en un producto.</div>';
                calcularTotal();
                return;
            }

            let html = '';
            carrito.forEach(item => {
                html += `
                    <div class="carrito-item">
                        <div class="item-info">
                            <div class="item-nombre">${item.nombre}</div>
                            <div class="item-precio">
                                Costo:
                                <input type="number" value="${item.costo.toFixed(2)}" min="0" step="0.01"
                                       style="width:80px;padding:3px 6px;border:1px solid #D6E2E8;border-radius:5px;font-size:12px;"
                                       onchange="cambiarCosto('${item.id}', this.value)">
                            </div>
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
            calcularTotal();
        }

        function calcularTotal() {
            let total = 0;
            carrito.forEach(item => total += item.costo * item.cantidad);
            document.getElementById('totalTxt').textContent = 'Q' + total.toFixed(2);
        }

        function registrarCompra() {
            if (carrito.length === 0) {
                alert("Agrega al menos un producto.");
                return;
            }
            const proveedor = document.getElementById('proveedor').value;
            if (!proveedor) {
                alert("Debes seleccionar un proveedor.");
                return;
            }

            document.getElementById('inputItems').value = JSON.stringify(carrito);
            document.getElementById('inputProveedor').value = proveedor;
            document.getElementById('formCompra').submit();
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
                elseif ($e == "sin_proveedor") echo "Debes seleccionar un proveedor";
                else echo "No se pudo registrar la compra";
            ?>
        </div>
        <script>setTimeout(() => document.getElementById('toast')?.remove(), 3500);</script>
    <?php endif; ?>

</body>
</html>