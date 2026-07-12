<?php

declare(strict_types=1);

require_once __DIR__ . '/../backend/middleware/auth.php';

$admin = exigirSesionAdministrativa();
$idSolicitud = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de solicitud | GalaRent</title>
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <header class="admin-header">
        <div>
            <h1>GalaRent</h1>
            <p>Administrador: <?php echo htmlspecialchars($admin['nombre'], ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
        <nav class="admin-nav">
            <a href="solicitudes.php">Solicitudes</a>
            <button id="boton-logout" type="button">Cerrar sesion</button>
        </nav>
    </header>

    <main class="admin-contenido detalle-solicitud-page" data-id-solicitud="<?php echo $idSolicitud ? htmlspecialchars((string) $idSolicitud, ENT_QUOTES, 'UTF-8') : ''; ?>">
        <section class="admin-panel">
            <div class="detalle-encabezado">
                <div>
                    <h2>Detalle de solicitud</h2>
                    <p>Informacion registrada por el cliente.</p>
                </div>
                <a class="admin-link" href="solicitudes.php">Regresar a solicitudes</a>
            </div>

            <div id="detalle-solicitud-carga" class="mensaje mensaje--carga">
                Cargando solicitud...
            </div>

            <div id="detalle-solicitud-error" class="mensaje mensaje--error" hidden>
                No fue posible cargar la solicitud.
            </div>

            <div id="detalle-solicitud-accion" class="mensaje mensaje--exito" hidden></div>

            <div id="detalle-solicitud-contenido" class="detalle-solicitud" hidden>
                <div id="detalle-solicitud-foto" class="detalle-solicitud__foto">
                    <span>Sin fotografia</span>
                </div>

                <div class="detalle-solicitud__datos">
                    <section class="detalle-bloque">
                        <h3>Solicitud</h3>
                        <dl class="detalle-lista">
                            <div>
                                <dt>Folio</dt>
                                <dd id="detalle-folio">No especificado</dd>
                            </div>
                            <div>
                                <dt>Estado</dt>
                                <dd id="detalle-estado">No especificado</dd>
                            </div>
                            <div>
                                <dt>Fecha del evento</dt>
                                <dd id="detalle-fecha-evento">No especificado</dd>
                            </div>
                            <div>
                                <dt>Fecha de inicio</dt>
                                <dd id="detalle-fecha-inicio">No especificado</dd>
                            </div>
                            <div>
                                <dt>Fecha de devolucion</dt>
                                <dd id="detalle-fecha-fin">No especificado</dd>
                            </div>
                            <div>
                                <dt>Fecha de solicitud</dt>
                                <dd id="detalle-created-at">No especificado</dd>
                            </div>
                        </dl>
                    </section>

                    <section class="detalle-bloque">
                        <h3>Cliente</h3>
                        <dl class="detalle-lista">
                            <div>
                                <dt>Nombre</dt>
                                <dd id="detalle-cliente">No especificado</dd>
                            </div>
                            <div>
                                <dt>Telefono</dt>
                                <dd id="detalle-telefono">No especificado</dd>
                            </div>
                            <div>
                                <dt>Correo</dt>
                                <dd id="detalle-correo">No especificado</dd>
                            </div>
                        </dl>
                    </section>

                    <section class="detalle-bloque">
                        <h3>Prenda</h3>
                        <dl class="detalle-lista">
                            <div>
                                <dt>Nombre</dt>
                                <dd id="detalle-prenda">No especificado</dd>
                            </div>
                            <div>
                                <dt>Codigo</dt>
                                <dd id="detalle-codigo">No especificado</dd>
                            </div>
                            <div>
                                <dt>Categoria</dt>
                                <dd id="detalle-categoria">No especificado</dd>
                            </div>
                            <div>
                                <dt>Talla</dt>
                                <dd id="detalle-talla">No especificado</dd>
                            </div>
                            <div>
                                <dt>Color</dt>
                                <dd id="detalle-color">No especificado</dd>
                            </div>
                            <div>
                                <dt>Tipo de evento</dt>
                                <dd id="detalle-tipo-evento">No especificado</dd>
                            </div>
                        </dl>
                    </section>

                    <section class="detalle-bloque detalle-bloque--completo">
                        <h3>Observaciones</h3>
                        <p id="detalle-observaciones">No especificado</p>
                    </section>

                    <section id="acciones-solicitud" class="detalle-bloque detalle-acciones" hidden>
                        <h3>Acciones administrativas</h3>
                        <p>Estas acciones solo estan disponibles mientras la solicitud esta pendiente.</p>

                        <div id="acciones-solicitud-exito" class="mensaje mensaje--exito" hidden></div>
                        <div id="acciones-solicitud-error" class="mensaje mensaje--error" hidden></div>

                        <div class="acciones-solicitud__botones">
                            <button id="boton-confirmar-solicitud" class="boton-confirmar" type="button">
                                Confirmar solicitud
                            </button>
                        </div>

                        <form id="formulario-cancelar-solicitud" class="formulario-cancelacion">
                            <label for="motivo-cancelacion">Motivo de cancelacion</label>
                            <textarea id="motivo-cancelacion" name="motivo" rows="4" placeholder="Escribe el motivo para cancelar la solicitud"></textarea>
                            <button class="boton-cancelar" type="submit">Cancelar solicitud</button>
                        </form>
                    </section>

                    <section id="conversion-renta" class="detalle-bloque detalle-conversion" hidden>
                        <h3>Convertir en renta</h3>
                        <p>Disponible solo para solicitudes confirmadas.</p>

                        <form id="formulario-convertir-renta" class="formulario-conversion">
                            <div class="formulario-conversion__campos">
                                <label for="deposito-requerido">
                                    Deposito requerido
                                    <input id="deposito-requerido" name="deposito_requerido" type="number" min="0" step="0.01" inputmode="decimal">
                                </label>

                                <label for="descuento-renta">
                                    Descuento
                                    <input id="descuento-renta" name="descuento" type="number" min="0" step="0.01" inputmode="decimal">
                                </label>
                            </div>

                            <label for="observaciones-renta">
                                Observaciones administrativas
                                <textarea id="observaciones-renta" name="observaciones" rows="4" placeholder="Observaciones opcionales para la renta"></textarea>
                            </label>

                            <button id="boton-convertir-renta" class="boton-convertir" type="submit">
                                Convertir en renta
                            </button>
                        </form>
                    </section>
                </div>
            </div>

            <div id="logout-error" class="mensaje mensaje--error" hidden></div>
        </section>
    </main>

    <script src="assets/js/admin.js"></script>
</body>
</html>
