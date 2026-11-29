<article class="tarjeta-producto">
    <a href="producto.php?id=<?= (int) $producto['id'] ?>">
        <div class="foto-producto">
            <?php if ($producto['foto']): ?>
                <img src="<?= escapar($producto['foto']) ?>" alt="" width="768" height="512" loading="lazy">
            <?php else: ?>
                <?= icono('caja') ?>
            <?php endif; ?>
            <?php if ((int) $producto['stock'] === 0): ?>
                <span class="etiqueta agotado">Agotado</span>
            <?php endif; ?>
        </div>
        <div class="datos-tarjeta">
            <p class="nombre-producto"><?= escapar($producto['nombre']) ?></p>
            <p class="precio"><?= euros($producto['precio']) ?></p>
        </div>
    </a>
</article>
