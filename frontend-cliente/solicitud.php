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
    <title>Solicitud de renta | GalaRent</title>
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
        class="contenedor solicitud"
        data-id-prenda="<?php echo $idPrenda !== false && $idPrenda !== null ? htmlspecialchars((string) $idPrenda, ENT_QUOTES, 'UTF-8') : ''; ?>"
    >
        <div id="solicitud-carga" class="mensaje mensaje--carga">
            Cargando informacion de la prenda...
        </div>

        <div id="solicitud-error" class="mensaje mensaje--error" hidden>
            No fue posible cargar la solicitud.
        </div>

        <section id="solicitud-contenido" class="solicitud__contenido" hidden>
            <article class="solicitud__resumen">
                <h2 id="solicitud-prenda-nombre"></h2>
                <p id="solicitud-prenda-datos"></p>
                <p id="solicitud-prenda-precio"></p>
            </article>

            <form id="formulario-solicitud" class="formulario" novalidate>
                <p class="mensaje mensaje--aviso">
                    Enviar esta solicitud no confirma automaticamente la renta. El administrador revisara disponibilidad y se comunicara contigo.
                </p>

                <div id="formulario-error" class="mensaje mensaje--error" hidden></div>
                <div id="formulario-carga" class="mensaje mensaje--carga" hidden>
                    Enviando solicitud...
                </div>

                <div class="formulario__grid">
                    <label>
                        Nombres
                        <input type="text" name="nombres" autocomplete="given-name" required>
                    </label>

                    <label>
                        Apellidos
                        <input type="text" name="apellidos" autocomplete="family-name" required>
                    </label>

                    <label>
                        Telefono
                        <input type="tel" name="telefono" autocomplete="tel" required>
                    </label>

                    <label>
                        Correo
                        <input type="email" name="correo" autocomplete="email" required>
                    </label>

                    <label>
                        Fecha del evento
                        <input type="date" name="fecha_evento" required>
                    </label>

                    <label>
                        Fecha de inicio
                        <input type="date" name="fecha_inicio" required>
                    </label>

                    <label>
                        Fecha de devolucion
                        <input type="date" name="fecha_fin" required>
                    </label>

                    <label class="formulario__campo-completo">
                        Observaciones
                        <textarea name="observaciones" rows="4"></textarea>
                    </label>
                </div>

                <div class="detalle__acciones">
                    <a id="solicitud-regresar" class="boton-secundario" href="catalogo.php">Regresar</a>
                    <button id="boton-enviar-solicitud" class="boton-detalle" type="submit">
                        Enviar solicitud
                    </button>
                </div>
            </form>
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
