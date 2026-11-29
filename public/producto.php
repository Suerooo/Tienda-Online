<?php

require_once __DIR__ . '/../app/inicio.php';
require_once __DIR__ . '/../app/catalogo.php';

$id = enteroPositivo($_GET['id'] ?? null);
$producto = $id === null ? null : obtenerProducto($id);
if ($producto === null) {
    http_response_code(404);
    $titulo = 'Producto no encontrado';
    require __DIR__ . '/../app/vistas/cabecera.php';
    ?>
    <div class="estado-vacio">
        <?= icono('caja') ?>
        <h1>Producto no encontrado</h1>
        <a class="boton boton-secundario" href="index.php#catalogo">Volver al catálogo</a>
    </div>
    <?php
    require __DIR__ . '/../app/vistas/pie.php';
    exit;
}

$titulo = $producto['nombre'];
$stock = (int) $producto['stock'];
$yaEnCarrito = leerCarrito()[$id] ?? 0;
$maximo = min($stock, MAX_UNIDADES_PRODUCTO) - $yaEnCarrito;
require __DIR__ . '/../app/vistas/cabecera.php';
?>
<nav class="ruta" aria-label="Ruta del producto">
    <a href="index.php#catalogo">Catálogo</a>
    <span aria-hidden="true">/</span>
    <a href="index.php?categoria=<?= (int) $producto['categoria_id'] ?>#catalogo"><?= escapar($producto['categoria']) ?></a>
</nav>
<article class="detalle">
    <div class="detalle-foto">
        <?php if ($producto['foto']): ?>
            <img src="<?= escapar($producto['foto']) ?>" alt="<?= escapar($producto['nombre']) ?>" width="768" height="512">
        <?php else: ?>
            <?= icono('caja') ?>
            <span>Sin foto</span>
        <?php endif; ?>
    </div>
    <div class="detalle-datos">
        <h1><?= escapar($producto['nombre']) ?></h1>
        <p class="descripcion"><?= escapar($producto['descripcion']) ?></p>
        <p class="precio precio-grande"><?= euros($producto['precio']) ?></p>
        <?php if ($stock > 0): ?>
            <p class="etiqueta disponible"><?= $stock ?> <?= $stock === 1 ? 'unidad disponible' : 'unidades disponibles' ?></p>
        <?php else: ?>
            <p class="etiqueta agotado">Agotado</p>
        <?php endif; ?>

        <?php if ($maximo > 0): ?>
            <form class="compra" action="carrito.php" method="post">
                <input type="hidden" name="csrf" value="<?= tokenCsrf() ?>">
                <input type="hidden" name="accion" value="anadir">
                <input type="hidden" name="producto" value="<?= $id ?>">
                <label for="cantidad">Cantidad</label>
                <div class="control-compra">
                    <input type="number" name="cantidad" id="cantidad" min="1" max="<?= $maximo ?>" value="1" required>
                    <button class="boton boton-primario" type="submit"><?= icono('carrito') ?> Añadir al carrito</button>
                </div>
            </form>
        <?php elseif ($stock > 0): ?>
            <p class="texto-suave">Ya tienes en el carrito el máximo de unidades que puedes añadir.</p>
            <a class="boton boton-secundario" href="carrito.php">Ver carrito</a>
        <?php endif; ?>
    </div>
</article>
<section class="especificaciones" aria-labelledby="titulo-especificaciones">
    <h2 id="titulo-especificaciones">Especificaciones</h2>
    <dl>
        <dt>Marca</dt><dd><?= escapar($producto['marca']) ?></dd>
        <dt>Modelo</dt><dd><?= escapar($producto['modelo']) ?></dd>
        <dt>Categoría</dt><dd><?= escapar($producto['categoria']) ?></dd>
        <dt>Referencia</dt><dd><?= $id ?></dd>
    </dl>
</section>
<?php require __DIR__ . '/../app/vistas/pie.php'; ?>
