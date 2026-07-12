<?php

declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogo | GalaRent</title>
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

    <main class="contenedor catalogo">
        <section class="catalogo-filtros" aria-labelledby="catalogo-filtros-titulo">
            <div class="catalogo-filtros__encabezado">
                <h2 id="catalogo-filtros-titulo">Filtrar catalogo</h2>
                <p id="catalogo-resultados">Cargando prendas...</p>
            </div>

            <form id="formulario-filtros-catalogo" class="catalogo-filtros__formulario">
                <label>
                    Buscar por nombre
                    <input id="filtro-busqueda" name="busqueda" type="search" autocomplete="off">
                </label>
                <label>
                    Categoria
                    <select id="filtro-categoria" name="categoria">
                        <option value="">Todas</option>
                    </select>
                </label>
                <label>
                    Talla
                    <select id="filtro-talla" name="talla">
                        <option value="">Todas</option>
                    </select>
                </label>
                <label>
                    Color
                    <select id="filtro-color" name="color">
                        <option value="">Todos</option>
                    </select>
                </label>
                <label>
                    Tipo de evento
                    <select id="filtro-tipo-evento" name="tipo_evento">
                        <option value="">Todos</option>
                    </select>
                </label>
                <button id="boton-limpiar-filtros" class="boton-secundario" type="button">Limpiar filtros</button>
            </form>
        </section>

        <div id="mensaje-carga" class="mensaje mensaje--carga">
            Cargando prendas...
        </div>

        <div id="mensaje-error" class="mensaje mensaje--error" hidden>
            No fue posible cargar el catalogo en este momento.
        </div>

        <section
            id="contenedor-prendas"
            class="catalogo__grid"
            aria-live="polite"
        ></section>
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
