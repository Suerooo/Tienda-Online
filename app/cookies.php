<?php

require_once __DIR__ . '/funciones.php';

const COOKIE_CARRITO = 'bitbase_carrito';
const COOKIE_BUSQUEDAS = 'bitbase_busquedas';
const MAX_PRODUCTOS_CARRITO = 40;
const MAX_UNIDADES_PRODUCTO = 99;

function opcionesCookie(): array
{
    $carpeta = dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php');

    return [
        'path' => rtrim($carpeta, '/\\') . '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ];
}

function leerCookie(string $nombre): array
{
    $valor = $_COOKIE[$nombre] ?? '';
    if (!is_string($valor) || strlen($valor) > 4096) {
        return [];
    }

    $datos = json_decode($valor, true, 4);
    return is_array($datos) ? $datos : [];
}

function guardarCookie(string $nombre, array $datos): void
{
    $expira = $datos === [] ? time() - 3600 : time() + 30 * 24 * 60 * 60;
    setcookie($nombre, json_encode($datos, JSON_THROW_ON_ERROR), opcionesCookie() + ['expires' => $expira]);
}

function leerCarrito(): array
{
    $carrito = [];
    foreach (leerCookie(COOKIE_CARRITO) as $id => $cantidad) {
        $productoId = enteroPositivo($id);
        $unidades = enteroPositivo($cantidad, MAX_UNIDADES_PRODUCTO);
        if ($productoId !== null && $unidades !== null) {
            $carrito[$productoId] = $unidades;
        }
        if (count($carrito) === MAX_PRODUCTOS_CARRITO) {
            break;
        }
    }

    return $carrito;
}

function categoriasConsultadas(): array
{
    $categorias = [];
    foreach (leerCookie(COOKIE_BUSQUEDAS) as $valor) {
        $id = enteroPositivo($valor);
        if ($id !== null && !in_array($id, $categorias, true)) {
            $categorias[] = $id;
        }
        if (count($categorias) === 5) {
            break;
        }
    }

    return $categorias;
}

function recordarCategoria(int $id): void
{
    $categorias = categoriasConsultadas();
    if (($categorias[0] ?? null) === $id) {
        return;
    }

    $resto = array_diff($categorias, [$id]);
    guardarCookie(COOKIE_BUSQUEDAS, array_slice([$id, ...$resto], 0, 5));
}
