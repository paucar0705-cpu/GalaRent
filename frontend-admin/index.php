<?php

declare(strict_types=1);

require_once __DIR__ . '/../backend/middleware/auth.php';

$admin = exigirSesionAdministrativa();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administracion | GalaRent</title>
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <header class="admin-header">
        <div>
            <h1>GalaRent</h1>
            <p>Panel administrativo</p>
        </div>
        <nav class="admin-nav">
            <a href="../frontend-cliente/index.php">Volver al sitio publico</a>
            <button id="boton-logout" type="button">Cerrar sesion</button>
        </nav>
    </header>

    <main class="admin-contenido">
        <section class="admin-panel">
            <h2>Bienvenida</h2>
            <p>Hola, <?php echo htmlspecialchars($admin['nombre'], ENT_QUOTES, 'UTF-8'); ?>.</p>
            <p>Rol: <?php echo htmlspecialchars($admin['rol'], ENT_QUOTES, 'UTF-8'); ?></p>
            <p>Gestiona solicitudes, rentas, prendas y clientes desde este panel.</p>
            <div id="resumen-admin" class="resumen-admin"></div>
            <p>
                <a class="admin-link" href="solicitudes.php">Ver solicitudes de renta</a>
                <a class="admin-link" href="rentas.php">Ver rentas</a>
                <a class="admin-link" href="prendas.php">Ver prendas</a>
                <a class="admin-link" href="clientes.php">Ver clientes</a>
            </p>
            <div id="logout-error" class="mensaje mensaje--error" hidden></div>
        </section>
    </main>

    <script src="assets/js/admin.js?v=<?php echo filemtime(__DIR__ . '/assets/js/admin.js'); ?>"></script>
</body>
</html>
