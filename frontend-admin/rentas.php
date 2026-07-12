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
    <title>Rentas | GalaRent</title>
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
            <a href="solicitudes.php">Solicitudes</a>
            <a href="../frontend-cliente/index.php">Volver al sitio publico</a>
            <button id="boton-logout" type="button">Cerrar sesion</button>
        </nav>
    </header>

    <main class="admin-contenido">
        <section class="admin-panel">
            <h2>Rentas</h2>
            <p>Rentas registradas en GalaRent.</p>

            <div id="rentas-carga" class="mensaje mensaje--carga">
                Cargando rentas...
            </div>

            <div id="rentas-error" class="mensaje mensaje--error" hidden>
                No fue posible cargar las rentas.
            </div>

            <div id="rentas-tabla" class="tabla-contenedor" hidden></div>
        </section>
    </main>

    <script src="assets/js/admin.js"></script>
</body>
</html>
