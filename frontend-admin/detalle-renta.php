<?php

declare(strict_types=1);

require_once __DIR__ . '/../backend/middleware/auth.php';

$admin = exigirSesionAdministrativa();
$idRenta = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de renta | GalaRent</title>
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <header class="admin-header">
        <div>
            <h1>GalaRent</h1>
            <p>Administrador: <?php echo htmlspecialchars($admin['nombre'], ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
        <nav class="admin-nav">
            <a href="rentas.php">Rentas</a>
            <a href="solicitudes.php">Solicitudes</a>
            <button id="boton-logout" type="button">Cerrar sesion</button>
        </nav>
    </header>

    <main class="admin-contenido detalle-renta-page" data-id-renta="<?php echo $idRenta ? htmlspecialchars((string) $idRenta, ENT_QUOTES, 'UTF-8') : ''; ?>">
        <section class="admin-panel">
            <div class="detalle-encabezado">
                <div>
                    <h2>Detalle de renta</h2>
                    <p>Consulta de datos, prendas, pagos y penalizaciones.</p>
                </div>
                <a class="admin-link" href="rentas.php">Regresar a rentas</a>
            </div>

            <div id="detalle-renta-carga" class="mensaje mensaje--carga">
                Cargando renta...
            </div>

            <div id="detalle-renta-error" class="mensaje mensaje--error" hidden>
                No fue posible cargar la renta.
            </div>

            <div id="entrega-renta-mensaje" class="mensaje mensaje--exito" hidden></div>

            <div id="detalle-renta-contenido" class="detalle-renta" hidden>
                <section class="detalle-bloque">
                    <h3>Renta</h3>
                    <dl class="detalle-lista">
                        <div><dt>Folio</dt><dd id="renta-folio">No especificado</dd></div>
                        <div><dt>Estado</dt><dd id="renta-estado">No especificado</dd></div>
                        <div><dt>Cliente</dt><dd id="renta-cliente">No especificado</dd></div>
                        <div><dt>Telefono</dt><dd id="renta-telefono">No especificado</dd></div>
                        <div><dt>Correo</dt><dd id="renta-correo">No especificado</dd></div>
                        <div><dt>Administrador</dt><dd id="renta-admin">No especificado</dd></div>
                        <div><dt>Tipo de evento</dt><dd id="renta-tipo-evento">No especificado</dd></div>
                        <div><dt>Fecha del evento</dt><dd id="renta-fecha-evento">No especificado</dd></div>
                    </dl>
                </section>

                <section class="detalle-bloque">
                    <h3>Fechas</h3>
                    <dl class="detalle-lista">
                        <div><dt>Entrega prevista</dt><dd id="renta-entrega-prevista">No especificado</dd></div>
                        <div><dt>Devolucion prevista</dt><dd id="renta-devolucion-prevista">No especificado</dd></div>
                        <div><dt>Entrega real</dt><dd id="renta-entrega-real">No especificado</dd></div>
                        <div><dt>Devolucion real</dt><dd id="renta-devolucion-real">No especificado</dd></div>
                        <div><dt>Fecha de creacion</dt><dd id="renta-created-at">No especificado</dd></div>
                    </dl>
                </section>

                <section class="detalle-bloque">
                    <h3>Importes</h3>
                    <dl class="detalle-lista">
                        <div><dt>Subtotal</dt><dd id="renta-subtotal">No especificado</dd></div>
                        <div><dt>Descuento</dt><dd id="renta-descuento">No especificado</dd></div>
                        <div><dt>Total</dt><dd id="renta-total">No especificado</dd></div>
                        <div><dt>Deposito requerido</dt><dd id="renta-deposito">No especificado</dd></div>
                        <div><dt>Estado deposito</dt><dd id="renta-estado-deposito">No especificado</dd></div>
                        <div><dt>Total pagado vigente</dt><dd id="renta-total-pagado">No especificado</dd></div>
                        <div><dt>Penalizaciones vigentes</dt><dd id="renta-total-penalizaciones">No especificado</dd></div>
                        <div><dt>Saldo pendiente</dt><dd id="renta-saldo">No especificado</dd></div>
                    </dl>
                </section>

                <section class="detalle-bloque detalle-bloque--completo">
                    <h3>Prendas</h3>
                    <div id="renta-prendas" class="tabla-contenedor"></div>
                </section>

                <section class="detalle-bloque detalle-bloque--completo">
                    <h3>Pagos</h3>
                    <div id="renta-pagos" class="tabla-contenedor"></div>
                </section>

                <section class="detalle-bloque detalle-bloque--completo">
                    <h3>Penalizaciones</h3>
                    <div id="renta-penalizaciones" class="tabla-contenedor"></div>
                </section>

                <section class="detalle-bloque detalle-bloque--completo">
                    <h3>Observaciones</h3>
                    <p id="renta-observaciones">No especificado</p>
                </section>

                <section id="entrega-renta" class="detalle-bloque detalle-entrega" hidden>
                    <h3>Registrar entrega</h3>
                    <p class="detalle-entrega__aviso">Al confirmar, la renta pasara a entregada y las prendas cambiaran a estado Rentada.</p>

                    <form id="formulario-entrega-renta" class="formulario-entrega">
                        <label for="fecha-entrega-real">
                            Fecha real de entrega
                            <input id="fecha-entrega-real" name="fecha_entrega_real" type="datetime-local">
                        </label>

                        <div id="entrega-detalles" class="entrega-detalles"></div>

                        <button id="boton-entregar-renta" class="boton-confirmar" type="submit">
                            Confirmar entrega
                        </button>
                    </form>
                </section>

                <section id="devolucion-renta" class="detalle-bloque detalle-entrega" hidden>
                    <h3>Registrar devolucion</h3>
                    <p class="detalle-entrega__aviso">Al confirmar, las prendas pasaran a limpieza o reparacion.</p>
                    <form id="formulario-devolucion-renta" class="formulario-entrega">
                        <label for="fecha-devolucion-real">Fecha real de devolucion <input id="fecha-devolucion-real" name="fecha_devolucion_real" type="datetime-local"></label>
                        <div id="devolucion-detalles" class="entrega-detalles"></div>
                        <button id="boton-devolver-renta" class="boton-confirmar" type="submit">Confirmar devolucion</button>
                    </form>
                </section>

                <section class="detalle-bloque detalle-bloque--completo">
                    <h3>Registrar movimiento</h3>
                    <form id="formulario-pago" class="formulario-admin">
                        <label>Tipo <select name="tipo"><option value="anticipo">anticipo</option><option value="abono">abono</option><option value="liquidacion">liquidacion</option><option value="deposito">deposito</option><option value="devolucion_deposito">devolucion_deposito</option></select></label>
                        <label>Metodo <select name="id_metodo_pago"><option value="1">Efectivo</option><option value="2">Transferencia</option><option value="3">Otro</option></select></label>
                        <label>Importe <input name="importe" type="number" min="0.01" step="0.01" required></label>
                        <label>Fecha <input name="fecha_pago" type="datetime-local"></label>
                        <label>Observaciones <textarea name="observaciones" rows="3"></textarea></label>
                        <button type="submit">Registrar movimiento</button>
                    </form>
                </section>

                <section class="detalle-bloque detalle-bloque--completo">
                    <h3>Registrar penalizacion</h3>
                    <form id="formulario-penalizacion" class="formulario-admin">
                        <label>Prenda relacionada <select name="id_detalle" id="penalizacion-id-detalle"><option value="">Sin prenda especifica</option></select></label>
                        <label>Tipo <select name="tipo"><option value="retraso">retraso</option><option value="mancha">mancha</option><option value="dano">dano</option><option value="rotura">rotura</option><option value="perdida">perdida</option><option value="faltante">faltante</option><option value="otro">otro</option></select></label>
                        <label>Descripcion <textarea name="descripcion" rows="3" required></textarea></label>
                        <label>Importe <input name="importe" type="number" min="0.01" step="0.01" required></label>
                        <label>Fecha <input name="fecha" type="datetime-local"></label>
                        <button type="submit">Registrar penalizacion</button>
                    </form>
                </section>
            </div>

            <div id="logout-error" class="mensaje mensaje--error" hidden></div>
        </section>
    </main>

    <script src="assets/js/admin.js"></script>
</body>
</html>
