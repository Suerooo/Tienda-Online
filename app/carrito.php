<?php

require_once __DIR__ . '/base_datos.php';

function productosDelCarrito(array $carrito, bool $bloquear = false): array
{
    if ($carrito === []) {
        return [];
    }

    $marcas = implode(', ', array_fill(0, count($carrito), '?'));
    $sql = "SELECT id, nombre, precio, stock, foto FROM productos WHERE id IN ($marcas) ORDER BY id";
    if ($bloquear) {
        $sql .= ' FOR UPDATE';
    }

    $consulta = conexion()->prepare($sql);
    $consulta->execute(array_keys($carrito));
    return array_column($consulta->fetchAll(), null, 'id');
}
