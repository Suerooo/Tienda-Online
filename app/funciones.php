<?php

function escapar(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function euros(string|float $precio): string
{
    return number_format((float) $precio, 2, ',', '.') . ' €';
}

function precioEnCentimos(string $precio): int
{
    return (int) str_replace('.', '', $precio);
}

function precioDecimal(int $centimos): string
{
    return sprintf('%d.%02d', intdiv($centimos, 100), $centimos % 100);
}

function enteroPositivo(mixed $valor, int $maximo = PHP_INT_MAX): ?int
{
    if (!is_string($valor) && !is_int($valor)) {
        return null;
    }

    $entero = filter_var($valor, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => $maximo],
    ]);

    return $entero === false ? null : $entero;
}

function campo(string $nombre): string
{
    return is_string($_POST[$nombre] ?? null) ? $_POST[$nombre] : '';
}

function redirigir(string $pagina): never
{
    header('Location: ' . $pagina, true, 303);
    exit;
}

function fechaPedido(string $fecha): string
{
    $momento = new DateTimeImmutable($fecha, new DateTimeZone('UTC'));
    return $momento->setTimezone(new DateTimeZone('Atlantic/Canary'))->format('d/m/Y H:i');
}
