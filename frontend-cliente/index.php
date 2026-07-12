<?php

declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GalaRent | Renta de prendas para eventos</title>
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

    <main>
        <section class="inicio-hero">
            <img
                class="inicio-hero__imagen"
                src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1400&q=80"
                alt=""
                aria-hidden="true"
                onerror="this.hidden = true;"
            >
            <div class="contenedor inicio-hero__contenido">
                <div class="inicio-hero__texto">
                    <p class="inicio-hero__etiqueta">Renta para eventos</p>
                    <h1>Encuentra el look ideal para tu evento</h1>
                    <p>
                        Explora vestidos, trajes y accesorios disponibles para renta.
                    </p>
                    <div class="inicio-hero__acciones">
                        <a class="boton-detalle" href="catalogo.php">Ver catalogo</a>
                        <a class="boton-secundario" href="#como-funciona">Como funciona</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="contenedor inicio-seccion" aria-labelledby="categorias-titulo">
            <div class="inicio-seccion__encabezado">
                <h2 id="categorias-titulo">Explora por categoria</h2>
                <p>Encuentra opciones por tipo de evento o complemento.</p>
            </div>
            <div class="categorias-destacadas">
                <article class="categoria-card categoria-card--gala">
                    <div class="categoria-card__visual" aria-hidden="true">
                        <img src="https://images.unsplash.com/photo-1566174053879-31528523f8ae?auto=format&fit=crop&w=700&q=80" alt="" onerror="this.hidden = true;">
                    </div>
                    <h3>Vestidos de gala</h3>
                    <a href="catalogo.php?categoria=Vestidos%20de%20gala">Ver categoria</a>
                </article>
                <article class="categoria-card categoria-card--xv">
                    <div class="categoria-card__visual" aria-hidden="true">
                        <img src="https://images.unsplash.com/photo-1469371670807-013ccf25f16a?auto=format&fit=crop&w=700&q=80" alt="" onerror="this.hidden = true;">
                    </div>
                    <h3>Vestidos de XV anos</h3>
                    <a href="catalogo.php?categoria=Vestidos%20de%20XV%20anos">Ver categoria</a>
                </article>
                <article class="categoria-card categoria-card--trajes">
                    <div class="categoria-card__visual" aria-hidden="true">
                        <img src="https://images.unsplash.com/photo-1594938298603-c8148c4dae35?auto=format&fit=crop&w=700&q=80" alt="" onerror="this.hidden = true;">
                    </div>
                    <h3>Trajes</h3>
                    <a href="catalogo.php?categoria=Trajes">Ver categoria</a>
                </article>
                <article class="categoria-card categoria-card--smoking">
                    <div class="categoria-card__visual" aria-hidden="true">
                        <img src="https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=700&q=80" alt="" onerror="this.hidden = true;">
                    </div>
                    <h3>Smokings</h3>
                    <a href="catalogo.php?categoria=Smokings">Ver categoria</a>
                </article>
                <article class="categoria-card categoria-card--accesorios">
                    <div class="categoria-card__visual" aria-hidden="true">
                        <img src="https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=700&q=80" alt="" onerror="this.hidden = true;">
                    </div>
                    <h3>Accesorios</h3>
                    <a href="catalogo.php?categoria=Accesorios">Ver categoria</a>
                </article>
                <article class="categoria-card categoria-card--zapatos">
                    <div class="categoria-card__visual" aria-hidden="true">
                        <img src="https://images.unsplash.com/photo-1543163521-1bf539c55dd2?auto=format&fit=crop&w=700&q=80" alt="" onerror="this.hidden = true;">
                    </div>
                    <h3>Zapatos y bolsos</h3>
                    <a href="catalogo.php?categoria=Zapatos%20y%20bolsos">Ver categoria</a>
                </article>
            </div>
        </section>

        <section id="como-funciona" class="contenedor inicio-seccion" aria-labelledby="proceso-titulo">
            <div class="inicio-seccion__encabezado">
                <h2 id="proceso-titulo">Como funciona</h2>
                <p>Enviar una solicitud no confirma automaticamente la renta.</p>
            </div>
            <ol class="pasos-renta">
                <li>
                    <span>1</span>
                    <strong>Explora el catalogo.</strong>
                    <p>Revisa las prendas publicas y usa los filtros disponibles.</p>
                </li>
                <li>
                    <span>2</span>
                    <strong>Elige una prenda.</strong>
                    <p>Abre el detalle para ver informacion, precio y fotografias.</p>
                </li>
                <li>
                    <span>3</span>
                    <strong>Envia tu solicitud.</strong>
                    <p>Captura tus datos y las fechas deseadas para el evento.</p>
                </li>
                <li>
                    <span>4</span>
                    <strong>Espera la confirmacion del administrador.</strong>
                    <p>El equipo revisa disponibilidad antes de confirmar la renta.</p>
                </li>
            </ol>
        </section>

        <section id="prendas-destacadas" class="contenedor inicio-seccion prendas-destacadas" aria-labelledby="destacadas-titulo">
            <div class="inicio-seccion__encabezado">
                <h2 id="destacadas-titulo">Prendas destacadas</h2>
                <p>Opciones disponibles tomadas del catalogo real.</p>
            </div>
            <div id="inicio-destacadas-mensaje" class="mensaje mensaje--carga">
                Cargando prendas destacadas...
            </div>
            <div id="inicio-destacadas-grid" class="catalogo__grid" aria-live="polite"></div>
        </section>

        <section id="contacto" class="contenedor inicio-seccion contacto-basico" aria-labelledby="contacto-titulo">
            <div class="inicio-seccion__encabezado">
                <h2 id="contacto-titulo">Contacto</h2>
                <p>Informacion ficticia para demostracion academica.</p>
            </div>
            <div class="contacto-basico__grid">
                <p><strong>Correo:</strong> contacto@galarent-demo.local</p>
                <p><strong>Telefono:</strong> 55 1234 5678</p>
                <p><strong>Horario:</strong> Lunes a sabado, 10:00 a 19:00</p>
                <p><strong>Ciudad:</strong> Ciudad de Mexico</p>
            </div>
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
