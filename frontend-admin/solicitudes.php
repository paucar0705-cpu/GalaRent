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
    <title>Solicitudes | GalaRent</title>
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <header class="admin-header">
        <div>
            <h1>GalaRent</h1>
            <p>Administrador: <?php echo htmlspecialchars($admin['nombre'], ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
        <nav class="admin-nav">
            <a href="index.php">Inicio</a>
            <a href="../frontend-cliente/index.php">Volver al sitio publico</a>
            <button id="boton-logout" type="button">Cerrar sesion</button>
        </nav>
    </header>

    <main class="admin-contenido">
        <section class="admin-panel">
            <h2>Solicitudes de renta</h2>
            <p>Solicitudes publicas registradas por clientes.</p>

            <div id="solicitudes-carga" class="mensaje mensaje--carga">
                Cargando solicitudes...
            </div>

            <div id="solicitudes-error" class="mensaje mensaje--error" hidden>
                No fue posible cargar las solicitudes.
            </div>

            <div id="solicitudes-tabla" class="tabla-contenedor" hidden></div>
        </section>
    </main>

    <script src="assets/js/admin.js?v=<?php echo filemtime(__DIR__ . '/assets/js/admin.js'); ?>"></script>
</body>
</html>
