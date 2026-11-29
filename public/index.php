<?php

require_once __DIR__ . '/../app/inicio.php';
require_once __DIR__ . '/../app/catalogo.php';

$categorias = listarCategorias();
$categoriaId = enteroPositivo($_GET['categoria'] ?? null);
if (!in_array($categoriaId, array_map('intval', array_column($categorias, 'id')), true)) {
    $categoriaId = null;
}

$busqueda = normalizarBusqueda($_GET['q'] ?? null);
$productos = buscarProductos($busqueda, $categoriaId);
if ($busqueda !== '' && $productos !== []) {
    recordarCategoria((int) $productos[0]['categoria_id']);
}

$esInicio = $busqueda === '' && $categoriaId === null;
$recomendados = $esInicio ? recomendarProductos(categoriasConsultadas()) : [];
$titulo = 'Catálogo';
$enlaceTodas = $busqueda === '' ? 'index.php#catalogo' : 'index.php?' . http_build_query(['q' => $busqueda]) . '#catalogo';
require __DIR__ . '/../app/vistas/cabecera.php';
?>
<?php if ($esInicio): ?>
    <section class="portada" aria-labelledby="titulo-portada">
        <img src="assets/img/portada.webp" alt="" width="1536" height="1024" fetchpriority="high">
        <div class="portada-contenido">
            <h1 id="titulo-portada">Monta tu <span>próximo PC.</span></h1>
            <p>Encuentra los componentes para montar o mejorar tu equipo.</p>
            <a class="boton boton-primario" href="#catalogo">Ver catálogo</a>
        </div>
    </section>
<?php endif; ?>

<section class="seccion catalogo" id="catalogo">
    <?php if ($esInicio): ?>
        <div class="encabezado-catalogo">
            <h2>Catálogo de productos</h2>
            <?php if ($recomendados !== []): ?>
                <a class="enlace" href="#recomendaciones">Ver recomendaciones</a>
            <?php endif; ?>
        </div>
    <?php elseif ($busqueda !== ''): ?>
        <h1>Resultados para «<?= escapar($busqueda) ?>»</h1>
    <?php else: ?>
        <h1>Catálogo de productos</h1>
    <?php endif; ?>

    <nav class="categorias" aria-label="Categorías del catálogo">
        <a href="<?= escapar($enlaceTodas) ?>"<?= $categoriaId === null ? ' aria-current="page"' : '' ?>>Todos</a>
        <?php foreach ($categorias as $categoria): ?>
            <?php
            $parametros = ['categoria' => $categoria['id']];
            if ($busqueda !== '') {
                $parametros['q'] = $busqueda;
            }
            ?>
            <a href="index.php?<?= escapar(http_build_query($parametros)) ?>#catalogo"
                <?= $categoriaId === (int) $categoria['id'] ? 'aria-current="page"' : '' ?>><?= escapar($categoria['nombre']) ?></a>
        <?php endforeach; ?>
    </nav>

    <?php if ($productos === []): ?>
        <div class="estado-vacio">
            <?= icono('buscar') ?>
            <h2>No hay productos que coincidan</h2>
            <a class="boton boton-secundario" href="index.php#catalogo">Volver al catálogo</a>
        </div>
    <?php else: ?>
        <div class="rejilla-productos">
            <?php foreach ($productos as $producto): ?>
                <?php require __DIR__ . '/../app/vistas/tarjeta.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php if ($recomendados !== []): ?>
    <section class="seccion recomendaciones" id="recomendaciones">
        <h2>Recomendados para ti</h2>
        <p class="texto-suave">Según tus últimas búsquedas en este navegador.</p>
        <div class="rejilla-productos">
            <?php foreach ($recomendados as $producto): ?>
                <?php require __DIR__ . '/../app/vistas/tarjeta.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php require __DIR__ . '/../app/vistas/pie.php'; ?>
