<?php

function icono(string $nombre): string
{
    $trazo = match ($nombre) {
        'chip' => '<rect x="6" y="6" width="12" height="12" rx="2"/><path d="M9 2v4m6-4v4M9 18v4m6-4v4M2 9h4m-4 6h4m12-6h4m-4 6h4"/><rect x="10" y="10" width="4" height="4" rx=".5"/>',
        'buscar' => '<circle cx="11" cy="11" r="6.5"/><path d="m16 16 4 4"/>',
        'cuenta' => '<circle cx="12" cy="8" r="3.2"/><path d="M5 20v-1a5 5 0 0 1 5-5h4a5 5 0 0 1 5 5v1"/>',
        'carrito' => '<path d="M3 4h2l2.3 10h10.9l2.2-7H6"/><circle cx="9" cy="19" r="1"/><circle cx="17" cy="19" r="1"/>',
        'caja' => '<path d="M12 3.3 21 8v8l-9 4.7L3 16V8l9-4.7ZM3.4 8.2 12 13l8.6-4.8M12 13v7.3M7.7 5.6l8.8 4.9"/>',
        default => '',
    };

    return '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
        stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . $trazo . '</svg>';
}
