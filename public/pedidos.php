<?php

require_once __DIR__ . '/../app/inicio.php';
require_once __DIR__ . '/../app/pedidos.php';

$cliente = $_SESSION['cliente'] ?? null;
if ($cliente === null) {
    redirigir('login.php');
}

$pedidos = pedidosDelCliente($cliente['id']);
$titulo = 'Mis pedidos';
require __DIR__ . '/../app/vistas/cabecera.php';
?>
<div class="encabezado-pagina">
    <div>
        <h1>Mis pedidos</h1>
        <p class="texto-suave"><?= escapar($cliente['nombre']) ?></p>
    </div>
    <a class="enlace" href="index.php#catalogo">Volver al catálogo</a>
</div>

<?php if ($pedidos === []): ?>
    <div class="estado-vacio">
        <?= icono('caja') ?>
        <h2>Todavía no tienes pedidos</h2>
        <a class="boton boton-primario" href="index.php#catalogo">Ver catálogo</a>
    </div>
<?php else: ?>
    <div class="lista-pedidos">
        <?php foreach ($pedidos as $id => $pedido): ?>
            <article class="pedido">
                <header class="pedido-cabecera">
                    <div>
                        <h2>Pedido #<?= (int) $id ?></h2>
                        <p class="texto-suave"><?= fechaPedido($pedido['fecha']) ?></p>
                    </div>
                    <p class="precio"><?= euros($pedido['total']) ?></p>
                </header>
                <ul class="detalle-pedido">
                    <?php foreach ($pedido['productos'] as $producto): ?>
                        <li>
                            <span><?= escapar($producto['nombre_producto']) ?></span>
                            <span><?= (int) $producto['cantidad'] ?> × <?= euros($producto['precio_unitario']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/../app/vistas/pie.php'; ?>
