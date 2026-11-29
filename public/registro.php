<?php

require_once __DIR__ . '/../app/inicio.php';
require_once __DIR__ . '/../app/clientes.php';

$desdeCarrito = ($_GET['desde'] ?? '') === 'carrito';
$destino = $desdeCarrito ? 'carrito.php' : 'index.php';
$continuacion = $desdeCarrito ? '?desde=carrito' : '';
if (isset($_SESSION['cliente'])) {
    redirigir($destino);
}

$nombre = '';
$email = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    comprobarCsrf();
    $nombre = trim(campo('nombre'));
    $email = strtolower(trim(campo('email')));
    $contrasena = campo('contrasena');

    if ($nombre === '' || !mb_check_encoding($nombre, 'UTF-8') || mb_strlen($nombre) > 80) {
        $error = 'Escribe un nombre de hasta 80 caracteres.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
        $error = 'Escribe un correo electrónico válido.';
    } elseif (!mb_check_encoding($contrasena, 'UTF-8') || mb_strlen($contrasena) < 8
        || strlen($contrasena) > 72 || str_contains($contrasena, "\0")) {
        $error = 'Usa una contraseña de al menos 8 caracteres y hasta 72 bytes.';
    } else {
        try {
            iniciarSesionCliente(crearCliente($nombre, $email, $contrasena));
            avisar('Tu cuenta ya está creada.');
            redirigir($destino);
        } catch (DomainException $problema) {
            $error = $problema->getMessage();
        }
    }
}

$titulo = 'Crear cuenta';
require __DIR__ . '/../app/vistas/cabecera.php';
?>
<section class="cuenta">
    <h1>Crear cuenta</h1>
    <p class="texto-suave">Regístrate para hacer pedidos y consultar tu historial.</p>
    <?php if ($error !== ''): ?>
        <p class="aviso aviso-error" role="alert"><?= escapar($error) ?></p>
    <?php endif; ?>
    <form class="formulario-cuenta" action="registro.php<?= $continuacion ?>" method="post">
        <input type="hidden" name="csrf" value="<?= tokenCsrf() ?>">
        <label for="nombre">Nombre</label>
        <input type="text" name="nombre" id="nombre" value="<?= escapar($nombre) ?>" maxlength="80" autocomplete="name" required>
        <label for="email">Correo electrónico</label>
        <input type="email" name="email" id="email" value="<?= escapar($email) ?>" maxlength="254" autocomplete="email" required>
        <label for="contrasena">Contraseña</label>
        <input type="password" name="contrasena" id="contrasena" minlength="8" maxlength="72"
               autocomplete="new-password" aria-describedby="ayuda-contrasena" required>
        <span class="ayuda-campo" id="ayuda-contrasena">Mínimo de 8 caracteres.</span>
        <button class="boton boton-primario" type="submit">Crear cuenta</button>
    </form>
    <p class="alternativa-cuenta">¿Ya tienes cuenta? <a href="login.php<?= $continuacion ?>">Inicia sesión</a></p>
</section>
<?php require __DIR__ . '/../app/vistas/pie.php'; ?>
