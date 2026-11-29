<?php

require_once __DIR__ . '/cookies.php';

set_exception_handler(function (Throwable $error): void {
    error_log((string) $error);
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'No se ha podido cargar BitBase. Comprueba la conexión a la base de datos e inténtalo de nuevo.';
});

session_name('bitbase_sesion');
session_set_cookie_params(opcionesCookie() + ['lifetime' => 0]);
session_start(['use_strict_mode' => true]);

function iniciarSesionCliente(array $cliente): void
{
    session_regenerate_id(true);
    $_SESSION = ['cliente' => ['id' => (int) $cliente['id'], 'nombre' => $cliente['nombre']]];
}

function tokenCsrf(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function comprobarCsrf(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', campo('csrf')) || campo('csrf') === '') {
        http_response_code(403);
        exit('El formulario ha caducado. Vuelve a cargar la página.');
    }
}

function avisar(string $mensaje, string $tipo = 'correcto'): void
{
    $_SESSION['aviso'] = ['mensaje' => $mensaje, 'tipo' => $tipo];
}

function obtenerAviso(): ?array
{
    $aviso = $_SESSION['aviso'] ?? null;
    unset($_SESSION['aviso']);
    return $aviso;
}
