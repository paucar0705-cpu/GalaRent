<?php

declare(strict_types=1);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/../backend/middleware/auth.php';

redirigirSiYaInicioSesion('index.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login administrador | GalaRent</title>
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body class="admin-login">
    <main class="login">
        <section class="login__panel">
            <h1>GalaRent</h1>
            <p>Acceso administrativo</p>
            <p><a class="admin-link" href="../frontend-cliente/index.php">Volver al sitio publico</a></p>

            <form id="formulario-login" class="formulario-login" novalidate>
                <div id="login-error" class="mensaje mensaje--error" hidden></div>
                <div id="login-carga" class="mensaje mensaje--carga" hidden>
                    Iniciando sesion...
                </div>

                <label>
                    Usuario o correo
                    <input type="text" name="usuario" autocomplete="username" required>
                </label>

                <label>
                    Contrasena
                    <input type="password" name="password" autocomplete="current-password" required>
                </label>

                <button id="boton-login" type="submit">Iniciar sesion</button>
            </form>
        </section>
    </main>

    <script src="assets/js/admin.js"></script>
</body>
</html>
