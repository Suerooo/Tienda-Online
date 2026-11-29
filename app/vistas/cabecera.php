<?php

require_once __DIR__ . '/iconos.php';

$cliente = $_SESSION['cliente'] ?? null;
$unidadesCarrito = array_sum(leerCarrito());
$descripcionCarrito = $unidadesCarrito === 1 ? '1 unidad' : $unidadesCarrito . ' unidades';
$aviso = obtenerAviso();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escapar($titulo) ?> | BitBase</title>
    <link rel="stylesheet" href="assets/estilos.css">
    <script src="assets/buscador.js" defer></script>
</head>
<body>
<a class="saltar" href="#principal">Saltar al contenido</a>
<header class="cabecera">
    <div class="contenedor barra">
        <a class="marca" href="index.php" aria-label="BitBase, inicio">
            <span class="marca-icono"><?= icono('chip') ?></span>
            <span>Bit<span class="marca-color">Base</span></span>
        </a>
        <form class="buscador" id="buscador" role="search" action="index.php" method="get">
            <label for="buscar" class="solo-lector">Buscar componentes</label>
            <input type="search" name="q" id="buscar" role="combobox" aria-autocomplete="list"
                   aria-expanded="false" aria-controls="sugerencias" placeholder="Buscar componentes..."
                   autocomplete="off" maxlength="80" value="<?= escapar($busqueda ?? '') ?>">
            <button class="boton-buscar" type="submit" aria-label="Buscar"><?= icono('buscar') ?></button>
            <ul class="sugerencias" id="sugerencias" role="listbox" aria-label="Sugerencias" hidden></ul>
            <span id="estado-busqueda" class="solo-lector" role="status"></span>
        </form>
        <nav class="accesos" aria-label="Mi cuenta y carrito">
            <?php if ($cliente !== null): ?>
                <a href="pedidos.php" aria-label="Mis pedidos"><?= icono('cuenta') ?> <span class="etiqueta-nav">Mis pedidos</span></a>
                <form action="cerrar-sesion.php" method="post">
                    <input type="hidden" name="csrf" value="<?= tokenCsrf() ?>">
                    <button class="enlace cerrar-sesion" type="submit">Salir</button>
                </form>
            <?php else: ?>
                <a href="login.php" aria-label="Mi cuenta"><?= icono('cuenta') ?> <span class="etiqueta-nav">Mi cuenta</span></a>
            <?php endif; ?>
            <a class="acceso-carrito" href="carrito.php" aria-label="Carrito, <?= $descripcionCarrito ?>">
                <?= icono('carrito') ?> <span class="etiqueta-nav">Carrito</span>
                <span class="contador"><?= $unidadesCarrito ?></span>
            </a>
        </nav>
    </div>
</header>
<main class="contenedor principal" id="principal" tabindex="-1">
    <?php if ($aviso !== null): ?>
        <p class="aviso aviso-<?= escapar($aviso['tipo']) ?>" role="status"><?= escapar($aviso['mensaje']) ?></p>
    <?php endif; ?>
