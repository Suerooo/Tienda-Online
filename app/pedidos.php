<?php

require_once __DIR__ . '/carrito.php';

function crearPedido(int $clienteId, array $carrito): int
{
    if ($carrito === []) {
        throw new DomainException('El carrito está vacío.');
    }

    $pdo = conexion();
    $pdo->beginTransaction();

    try {
        // Bloquea los productos hasta confirmar o deshacer el pedido.
        $productos = productosDelCarrito($carrito, true);
        $total = 0;
        foreach ($carrito as $id => $cantidad) {
            $producto = $productos[$id] ?? null;
            if ($producto === null) {
                throw new DomainException('Hay un producto del carrito que ya no está disponible.');
            }
            if ($producto['stock'] < $cantidad) {
                throw new DomainException('No hay unidades suficientes de ' . $producto['nombre'] . '.');
            }
            $total += precioEnCentimos($producto['precio']) * $cantidad;
        }

        $insertarPedido = $pdo->prepare('INSERT INTO pedidos (cliente_id, total) VALUES (?, ?)');
        $insertarPedido->execute([$clienteId, precioDecimal($total)]);
        $pedidoId = (int) $pdo->lastInsertId();

        $insertarDetalle = $pdo->prepare('INSERT INTO detalle_pedido
            (pedido_id, producto_id, nombre_producto, cantidad, precio_unitario) VALUES (?, ?, ?, ?, ?)');
        $actualizarStock = $pdo->prepare('UPDATE productos SET stock = stock - ? WHERE id = ?');

        foreach ($productos as $id => $producto) {
            $cantidad = $carrito[$id];
            $insertarDetalle->execute([$pedidoId, $id, $producto['nombre'], $cantidad, $producto['precio']]);
            $actualizarStock->execute([$cantidad, $id]);
        }

        $pdo->commit();
        return $pedidoId;
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
}

function pedidosDelCliente(int $clienteId): array
{
    $consulta = conexion()->prepare('SELECT p.id, p.fecha, p.total,
        d.nombre_producto, d.cantidad, d.precio_unitario
        FROM pedidos p JOIN detalle_pedido d ON d.pedido_id = p.id
        WHERE p.cliente_id = ?
        ORDER BY p.fecha DESC, p.id DESC, d.id');
    $consulta->execute([$clienteId]);

    $pedidos = [];
    foreach ($consulta as $fila) {
        $id = $fila['id'];
        if (!isset($pedidos[$id])) {
            $pedidos[$id] = ['fecha' => $fila['fecha'], 'total' => $fila['total'], 'productos' => []];
        }
        $pedidos[$id]['productos'][] = $fila;
    }

    return $pedidos;
}
