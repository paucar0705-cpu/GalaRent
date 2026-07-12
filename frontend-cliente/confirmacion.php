<?php

declare(strict_types=1);

$folio = trim((string) ($_GET['folio'] ?? ''));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitud recibida | GalaRent</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <header class="encabezado">
        <div class="contenedor encabezado__contenido encabezado__contenido--nav">
            <a class="marca-publica" href="index.php">GalaRent</a>
            <nav class="navegacion-publica" aria-label="Navegacion principal">
                <a href="index.php">Inicio</a>
                <a href="catalogo.php">Catalogo</a>
                <a href="index.php#como-funciona">Como funciona</a>
                <a href="index.php#contacto">Contacto</a>
                <a class="navegacion-publica__admin" href="../frontend-admin/login.php">Acceso administrativo</a>
            </nav>
        </div>
    </header>

    <main class="contenedor confirmacion">
        <section class="confirmacion__panel">
            <h2>Solicitud recibida</h2>
            <p>Gracias. Tu solicitud fue recibida y queda pendiente de revision por el administrador.</p>

            <?php if ($folio !== ''): ?>
                <p class="confirmacion__folio">
                    Folio: <strong><?php echo htmlspecialchars($folio, ENT_QUOTES, 'UTF-8'); ?></strong>
                </p>
            <?php else: ?>
                <p class="mensaje mensaje--error">
                    No se recibio un folio valido para mostrar.
                </p>
            <?php endif; ?>

            <p>Esta solicitud todavia no representa una renta confirmada.</p>
            <a class="boton-detalle" href="catalogo.php">Volver al catalogo</a>
        </section>
    </main>

    <footer class="pie-publico">
        <div class="contenedor pie-publico__contenido">
            <div>
                <strong>GalaRent</strong>
                <p>Renta de vestidos, trajes y accesorios para eventos especiales.</p>
                <p class="pie-publico__aviso">Proyecto academico con datos ficticios.</p>
            </div>
            <nav class="pie-publico__nav" aria-label="Navegacion secundaria">
                <a href="index.php">Inicio</a>
                <a href="catalogo.php">Catalogo</a>
                <a href="index.php#como-funciona">Como funciona</a>
                <a href="index.php#contacto">Contacto</a>
                <a href="../frontend-admin/login.php">Acceso administrativo</a>
            </nav>
            <div class="pie-publico__contacto">
                <p>contacto@galarent-demo.local</p>
                <p>55 1234 5678</p>
                <p>Lun-Sab 10:00 a 19:00</p>
            </div>
        </div>
    </footer>
</body>
</html>
