<?php

require_once __DIR__ . '/base_datos.php';

function clientePorEmail(string $email): ?array
{
    $consulta = conexion()->prepare('SELECT id, nombre, contrasena FROM clientes WHERE email = ?');
    $consulta->execute([$email]);
    return $consulta->fetch() ?: null;
}

function crearCliente(string $nombre, string $email, string $contrasena): array
{
    $pdo = conexion();
    $consulta = $pdo->prepare('INSERT INTO clientes (nombre, email, contrasena) VALUES (?, ?, ?)');

    try {
        $consulta->execute([$nombre, $email, password_hash($contrasena, PASSWORD_DEFAULT)]);
    } catch (PDOException $error) {
        if ((int) ($error->errorInfo[1] ?? 0) === 1062) {
            throw new DomainException('Ya existe una cuenta con ese correo.');
        }
        throw $error;
    }

    return ['id' => (int) $pdo->lastInsertId(), 'nombre' => $nombre];
}
