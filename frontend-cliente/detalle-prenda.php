<?php

declare(strict_types=1);

$idPrenda = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de prenda | GalaRent</title>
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

    <main
        class="contenedor detalle"
        data-id-prenda="<?php echo $idPrenda !== false && $idPrenda !== null ? htmlspecialchars((string) $idPrenda, ENT_QUOTES, 'UTF-8') : ''; ?>"
    >
        <div id="detalle-carga" class="mensaje mensaje--carga">
            Cargando detalle de la prenda...
        </div>

        <div id="detalle-error" class="mensaje mensaje--error" hidden>
            No fue posible cargar el detalle de la prenda.
        </div>

        <section id="detalle-contenido" class="detalle__contenido" hidden>
            <div id="detalle-fotografias" class="detalle__fotografias"></div>

            <article class="detalle__informacion">
                <p id="detalle-codigo" class="detalle__codigo"></p>
                <h2 id="detalle-nombre"></h2>
                <p id="detalle-descripcion" class="detalle__descripcion"></p>

                <dl class="detalle__datos">
                    <div>
                        <dt>Categoria</dt>
                        <dd id="detalle-categoria"></dd>
                    </div>
                    <div>
                        <dt>Talla</dt>
                        <dd id="detalle-talla"></dd>
                    </div>
                    <div>
                        <dt>Color</dt>
                        <dd id="detalle-color"></dd>
                    </div>
                    <div>
                        <dt>Tipo de evento</dt>
                        <dd id="detalle-tipo-evento"></dd>
                    </div>
                    <div>
                        <dt>Precio de renta</dt>
                        <dd id="detalle-precio"></dd>
                    </div>
                    <div>
                        <dt>Estado</dt>
                        <dd id="detalle-estado"></dd>
                    </div>
                </dl>

                <div class="detalle__acciones">
                    <a class="boton-secundario" href="catalogo.php">Regresar al catalogo</a>
                    <a id="detalle-solicitar" class="boton-detalle" href="#">Solicitar renta</a>
                </div>
            </article>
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

    <script src="assets/js/cliente.js"></script>
</body>
</html>
