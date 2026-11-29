<?php

require_once __DIR__ . '/../app/catalogo.php';
require_once __DIR__ . '/../app/cookies.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$busqueda = normalizarBusqueda($_GET['q'] ?? null);
if (mb_strlen($busqueda) < 2) {
    echo '[]';
    exit;
}

try {
    $resultados = buscarProductos($busqueda, null, 6);
    if ($resultados !== []) {
        recordarCategoria((int) $resultados[0]['categoria_id']);
    }

    $sugerencias = array_map(function (array $producto): array {
        return [
            'nombre' => $producto['nombre'],
            'precio' => euros($producto['precio']),
            'url' => 'producto.php?id=' . $producto['id'],
        ];
    }, $resultados);

    echo json_encode($sugerencias, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
} catch (Throwable $error) {
    error_log((string) $error);
    http_response_code(500);
    echo json_encode(['error' => 'No se pudo completar la búsqueda.']);
}
