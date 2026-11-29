<?php

require_once __DIR__ . '/../app/inicio.php';
require_once __DIR__ . '/../app/clientes.php';

$desdeCarrito = ($_GET['desde'] ?? '') === 'carrito';
$destino = $desdeCarrito ? 'carrito.php' : 'index.php';
$continuacion = $desdeCarrito ? '?desde=carrito' : '';
if (isset($_SESSION['cliente'])) {
    redirigir($destino);
}

$email = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    comprobarCsrf();
    $email = strtolower(trim(campo('email')));
    $contrasena = campo('contrasena');
    $cliente = filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($email) <= 254
        ? clientePorEmail($email)
        : null;

    if ($cliente !== null && strlen($contrasena) <= 72 && !str_contains($contrasena, "\0")
        && password_verify($contrasena, $cliente['contrasena'])) {
        iniciarSesionCliente($cliente);
        redirigir($destino);
    }
    $error = 'El correo o la contraseña no son correctos.';
}

$titulo = 'Iniciar sesión';
require __DIR__ . '/../app/vistas/cabecera.php';
?>
<section class="cuenta">
    <h1>Iniciar sesión</h1>
    <?php if ($desdeCarrito): ?>
        <p class="texto-suave">Accede a tu cuenta para hacer el pedido.</p>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
        <p class="aviso aviso-error" role="alert"><?= escapar($error) ?></p>
    <?php endif; ?>
    <form class="formulario-cuenta" action="login.php<?= $continuacion ?>" method="post">
        <input type="hidden" name="csrf" value="<?= tokenCsrf() ?>">
        <label for="email">Correo electrónico</label>
        <input type="email" name="email" id="email" value="<?= escapar($email) ?>" maxlength="254" autocomplete="email" required>
        <label for="contrasena">Contraseña</label>
        <input type="password" name="contrasena" id="contrasena" autocomplete="current-password" required>
        <button class="boton boton-primario" type="submit">Iniciar sesión</button>
    </form>
    <p class="alternativa-cuenta">¿Todavía no tienes cuenta? <a href="registro.php<?= $continuacion ?>">Regístrate</a></p>
</section>
<?php require __DIR__ . '/../app/vistas/pie.php'; ?>
