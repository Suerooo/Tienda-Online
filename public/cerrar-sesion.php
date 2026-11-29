<?php

require_once __DIR__ . '/../app/inicio.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit;
}

comprobarCsrf();
$_SESSION = [];
session_regenerate_id(true);
avisar('Has cerrado sesión.');
redirigir('index.php');
