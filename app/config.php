<?php

return [
    'host' => getenv('DB_HOST') ?: '127.0.0.1',
    'puerto' => getenv('DB_PORT') ?: '3306',
    'base' => getenv('DB_NAME') ?: 'bitbase',
    'usuario' => getenv('DB_USER') ?: 'root',
    'contrasena' => getenv('DB_PASS') === false ? '' : getenv('DB_PASS'),
];
