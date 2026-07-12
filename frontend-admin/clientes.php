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
    <title>Clientes | GalaRent</title>
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <header class="admin-header">
        <div><h1>GalaRent</h1><p>Administrador: <?php echo htmlspecialchars($admin['nombre'], ENT_QUOTES, 'UTF-8'); ?></p></div>
        <nav class="admin-nav"><a href="index.php">Inicio</a><a href="rentas.php">Rentas</a><a href="prendas.php">Prendas</a><a href="../frontend-cliente/index.php">Volver al sitio publico</a><button id="boton-logout" type="button">Cerrar sesion</button></nav>
    </header>
    <main class="admin-contenido">
        <section class="admin-panel">
            <div class="detalle-encabezado">
                <div>
                    <h2>Clientes</h2>
                    <p>Consulta, registro y edicion basica de clientes.</p>
                </div>
                <button id="boton-nuevo-cliente" type="button">Nuevo cliente</button>
            </div>
            <form id="formulario-buscar-clientes" class="filtros-admin">
                <label>
                    Buscar cliente
                    <input id="clientes-busqueda" name="buscar" type="search" autocomplete="off">
                </label>
                <button type="submit">Buscar</button>
                <button id="boton-limpiar-clientes" type="button">Limpiar</button>
            </form>
            <form id="formulario-cliente" class="formulario-admin">
                <input type="hidden" name="id_cliente" id="cliente-id">
                <label>Nombres <input name="nombres" required></label>
                <label>Apellidos <input name="apellidos" required></label>
                <label>Telefono <input name="telefono" required></label>
                <label>Correo <input name="correo" type="email"></label>
                <label>Direccion <input name="direccion"></label>
                <label>Notas <textarea name="notas" rows="3"></textarea></label>
                <label>Activo <select name="activo"><option value="1">Si</option><option value="0">No</option></select></label>
                <button id="boton-guardar-cliente" type="submit">Registrar cliente</button>
            </form>
            <div id="clientes-mensaje" class="mensaje mensaje--exito" hidden></div>
            <div id="clientes-carga" class="mensaje mensaje--carga">Cargando clientes...</div>
            <div id="clientes-error" class="mensaje mensaje--error" hidden></div>
            <div id="clientes-tabla" class="tabla-contenedor" hidden></div>
            <div id="cliente-rentas" class="tabla-contenedor"></div>
        </section>
    </main>
    <script src="assets/js/admin.js"></script>
</body>
</html>
