<?php

require_once __DIR__ . '/base_datos.php';

const SELECT_PRODUCTOS = 'SELECT p.*, c.nombre AS categoria
    FROM productos p JOIN categorias c ON p.categoria_id = c.id';

function listarCategorias(): array
{
    return conexion()->query('SELECT id, nombre FROM categorias ORDER BY id')->fetchAll();
}

function obtenerProducto(int $id): ?array
{
    $consulta = conexion()->prepare(SELECT_PRODUCTOS . ' WHERE p.id = ?');
    $consulta->execute([$id]);
    return $consulta->fetch() ?: null;
}

function normalizarBusqueda(mixed $texto): string
{
    if (!is_string($texto) || !mb_check_encoding($texto, 'UTF-8')) {
        return '';
    }

    $texto = preg_replace('/\s+/u', ' ', mb_substr($texto, 0, 160));
    return trim(mb_substr(trim($texto), 0, 80));
}

function patronBusqueda(string $texto): string
{
    return strtr($texto, ['!' => '!!', '%' => '!%', '_' => '!_']);
}

function buscarProductos(string $texto = '', ?int $categoria = null, int $limite = 0): array
{
    $condiciones = [];
    $valores = [];
    $orden = 'p.id';
    if ($texto !== '') {
        foreach (explode(' ', $texto) as $palabra) {
            $condiciones[] = "CONCAT_WS(' ', p.nombre, p.marca, p.modelo, c.nombre, p.descripcion)
                LIKE ? ESCAPE '!'";
            $valores[] = '%' . patronBusqueda($palabra) . '%';
        }
        $orden = "CASE WHEN p.nombre LIKE ? ESCAPE '!' THEN 0
            WHEN c.nombre LIKE ? ESCAPE '!' THEN 1 ELSE 2 END, p.id";
    }
    if ($categoria !== null) {
        $condiciones[] = 'p.categoria_id = ?';
        $valores[] = $categoria;
    }
    if ($texto !== '') {
        $prefijo = patronBusqueda($texto) . '%';
        array_push($valores, $prefijo, $prefijo);
    }

    $sql = SELECT_PRODUCTOS;
    if ($condiciones !== []) {
        $sql .= ' WHERE ' . implode(' AND ', $condiciones);
    }
    $sql .= ' ORDER BY ' . $orden;
    if ($limite > 0) {
        $sql .= ' LIMIT ' . $limite;
    }

    $consulta = conexion()->prepare($sql);
    $consulta->execute($valores);
    return $consulta->fetchAll();
}

function recomendarProductos(array $categorias): array
{
    if ($categorias === []) {
        return [];
    }

    $marcas = implode(', ', array_fill(0, count($categorias), '?'));
    $consulta = conexion()->prepare(SELECT_PRODUCTOS . "
        WHERE p.stock > 0 AND p.categoria_id IN ($marcas)
        ORDER BY FIELD(p.categoria_id, $marcas), p.id LIMIT 4");
    $consulta->execute([...$categorias, ...$categorias]);
    return $consulta->fetchAll();
}
