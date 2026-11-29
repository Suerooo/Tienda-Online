<?php

require_once __DIR__ . '/../app/inicio.php';
require_once __DIR__ . '/../app/catalogo.php';
require_once __DIR__ . '/../app/pedidos.php';

$carrito = leerCarrito();
$cliente = $_SESSION['cliente'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    comprobarCsrf();
    $accion = campo('accion');

    if ($accion === 'pedir') {
        if ($cliente === null) {
            redirigir('login.php?desde=carrito');
        }
        $tokenPedido = $_SESSION['token_pedido'] ?? null;
        if ($tokenPedido === null || !hash_equals($tokenPedido, campo('token_pedido'))) {
            avisar('Actualiza el carrito antes de confirmar el pedido.', 'error');
            redirigir('carrito.php');
        }
        unset($_SESSION['token_pedido']);

        try {
            $pedidoId = crearPedido($cliente['id'], $carrito);
            guardarCookie(COOKIE_CARRITO, []);
            avisar('Pedido #' . $pedidoId . ' realizado.');
            redirigir('pedidos.php');
        } catch (DomainException $problema) {
            avisar($problema->getMessage(), 'error');
        } catch (PDOException $problema) {
            if (!in_array((int) ($problema->errorInfo[1] ?? 0), [1205, 1213], true)) {
                throw $problema;
            }
            avisar('El stock se está actualizando. Revisa el carrito e inténtalo otra vez.', 'error');
        }
        redirigir('carrito.php');
    }

    $id = enteroPositivo(campo('producto'));
    if ($id === null || !in_array($accion, ['anadir', 'actualizar', 'quitar'], true)) {
        http_response_code(400);
        exit('La operación del carrito no es válida.');
    }

    if ($accion === 'quitar') {
        unset($carrito[$id], $_SESSION['token_pedido']);
        guardarCookie(COOKIE_CARRITO, $carrito);
        avisar('Producto retirado del carrito.');
        redirigir('carrito.php');
    }

    $destino = $accion === 'anadir' ? 'producto.php?id=' . $id : 'carrito.php';
    $cantidad = enteroPositivo(campo('cantidad'), MAX_UNIDADES_PRODUCTO);
    $producto = obtenerProducto($id);

    if ($cantidad === null || $producto === null || ($accion === 'actualizar' && !isset($carrito[$id]))) {
        avisar('No se ha podido actualizar el carrito con esa cantidad o producto.', 'error');
        redirigir($destino);
    }

    $unidades = $accion === 'anadir' ? ($carrito[$id] ?? 0) + $cantidad : $cantidad;
    if ($unidades > min((int) $producto['stock'], MAX_UNIDADES_PRODUCTO)) {
        avisar('La cantidad supera el stock disponible o el máximo de 99 unidades por producto.', 'error');
    } elseif (!isset($carrito[$id]) && count($carrito) >= MAX_PRODUCTOS_CARRITO) {
        avisar('El carrito admite hasta 40 productos distintos.', 'error');
    } else {
        $carrito[$id] = $unidades;
        unset($_SESSION['token_pedido']);
        guardarCookie(COOKIE_CARRITO, $carrito);
        avisar($accion === 'anadir' ? 'Producto añadido al carrito.' : 'Cantidad actualizada.');
    }
    redirigir($destino);
}

$productos = productosDelCarrito($carrito);
$total = 0;
$pedidoDisponible = $carrito !== [];
foreach ($carrito as $id => $cantidad) {
    $producto = $productos[$id] ?? null;
    if ($producto === null) {
        $pedidoDisponible = false;
        continue;
    }
    if ($producto['stock'] < $cantidad) {
        $pedidoDisponible = false;
    }
    $total += precioEnCentimos($producto['precio']) * $cantidad;
}

$titulo = 'Carrito';
require __DIR__ . '/../app/vistas/cabecera.php';
?>
<div class="encabezado-pagina">
    <h1>Mi carrito</h1>
    <a class="enlace" href="index.php#catalogo">Seguir comprando</a>
</div>

<?php if ($carrito === []): ?>
    <div class="estado-vacio">
        <?= icono('carrito') ?>
        <h2>Tu carrito está vacío</h2>
        <p>Añade productos desde su ficha para hacer un pedido.</p>
        <a class="boton boton-primario" href="index.php#catalogo">Ver catálogo</a>
    </div>
<?php else: ?>
    <div class="carrito-distribucion">
        <ul class="lineas-carrito" aria-label="Productos en el carrito">
            <?php foreach ($carrito as $id => $cantidad): ?>
                <?php
                $producto = $productos[$id] ?? null;
                $maximo = min((int) ($producto['stock'] ?? 0), MAX_UNIDADES_PRODUCTO);
                ?>
                <li class="linea-carrito">
                    <div class="miniatura">
                        <?php if ($producto && $producto['foto']): ?>
                            <img src="<?= escapar($producto['foto']) ?>" alt="" width="768" height="512">
                        <?php else: ?>
                            <?= icono('caja') ?>
                        <?php endif; ?>
                    </div>
                    <div class="linea-info">
                        <?php if ($producto !== null): ?>
                            <h2><a href="producto.php?id=<?= $id ?>"><?= escapar($producto['nombre']) ?></a></h2>
                            <p class="texto-suave"><?= euros($producto['precio']) ?> por unidad</p>
                        <?php else: ?>
                            <h2>Producto no disponible</h2>
                        <?php endif; ?>
                        <?php if ($maximo === 0): ?>
                            <p class="etiqueta agotado">Sin stock</p>
                        <?php elseif ($cantidad > $maximo): ?>
                            <p class="etiqueta agotado">Stock disponible: <?= $maximo ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="linea-acciones">
                        <?php if ($maximo > 0): ?>
                            <form action="carrito.php" method="post" class="actualizar-cantidad">
                                <input type="hidden" name="csrf" value="<?= tokenCsrf() ?>">
                                <input type="hidden" name="accion" value="actualizar">
                                <input type="hidden" name="producto" value="<?= $id ?>">
                                <label class="solo-lector" for="cantidad-<?= $id ?>">Cantidad de <?= escapar($producto['nombre']) ?></label>
                                <input type="number" id="cantidad-<?= $id ?>" name="cantidad" min="1" max="<?= $maximo ?>"
                                       value="<?= $cantidad ?>" required>
                                <button class="boton boton-secundario boton-pequeno" type="submit">Actualizar</button>
                            </form>
                        <?php else: ?>
                            <span><?= $cantidad ?> <?= $cantidad === 1 ? 'unidad' : 'unidades' ?></span>
                        <?php endif; ?>
                        <form action="carrito.php" method="post">
                            <input type="hidden" name="csrf" value="<?= tokenCsrf() ?>">
                            <input type="hidden" name="accion" value="quitar">
                            <input type="hidden" name="producto" value="<?= $id ?>">
                            <button class="enlace quitar" type="submit"
                                aria-label="Quitar <?= escapar($producto['nombre'] ?? 'producto no disponible') ?>">Quitar</button>
                        </form>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>

        <aside class="resumen">
            <h2>Resumen del pedido</h2>
            <div class="total">
                <span>Total</span>
                <strong><?= euros(precioDecimal($total)) ?></strong>
            </div>
            <?php if (!$pedidoDisponible): ?>
                <p class="texto-suave">Ajusta las cantidades o retira los productos sin stock para continuar.</p>
            <?php elseif ($cliente === null): ?>
                <a class="boton boton-primario" href="login.php?desde=carrito">Iniciar sesión para pedir</a>
            <?php else: ?>
                <?php $tokenPedido = $_SESSION['token_pedido'] ??= bin2hex(random_bytes(32)); ?>
                <form action="carrito.php" method="post">
                    <input type="hidden" name="csrf" value="<?= tokenCsrf() ?>">
                    <input type="hidden" name="accion" value="pedir">
                    <input type="hidden" name="token_pedido" value="<?= $tokenPedido ?>">
                    <button class="boton boton-primario" type="submit">Confirmar pedido</button>
                </form>
            <?php endif; ?>
        </aside>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/../app/vistas/pie.php'; ?>
