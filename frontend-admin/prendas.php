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
    <title>Prendas | GalaRent</title>
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <header class="admin-header">
        <div><h1>GalaRent</h1><p>Administrador: <?php echo htmlspecialchars($admin['nombre'], ENT_QUOTES, 'UTF-8'); ?></p></div>
        <nav class="admin-nav"><a href="index.php">Inicio</a><a href="rentas.php">Rentas</a><a href="clientes.php">Clientes</a><a href="../frontend-cliente/index.php">Volver al sitio publico</a><button id="boton-logout" type="button">Cerrar sesion</button></nav>
    </header>
    <main class="admin-contenido">
        <section class="admin-panel">
            <h2>Prendas</h2>
            <p>Gestion basica de prendas.</p>
            <form id="formulario-prenda" class="formulario-admin">
                <input type="hidden" name="id_prenda" id="prenda-id">
                <label>Codigo <input name="codigo" required></label>
                <label>Nombre <input name="nombre" required></label>
                <label>Categoria <select name="id_categoria" required></select></label>
                <label>Talla <select name="id_talla"></select></label>
                <label>Color <select name="id_color"></select></label>
                <label>Tipo de evento <select name="id_tipo_evento"></select></label>
                <label>Precio <input name="precio_renta" type="number" min="0" step="0.01" required></label>
                <label>Estado <select name="estado"><option value="disponible">disponible</option><option value="reservada">reservada</option><option value="rentada">rentada</option><option value="limpieza">limpieza</option><option value="reparacion">reparacion</option><option value="no_disponible">no_disponible</option></select></label>
                <label class="formulario-admin__campo-completo">URL de imagen principal <input name="fotografia_principal" type="text" placeholder="https://ejemplo.com/imagen.jpg o uploads/prendas/imagen.jpg"></label>
                <button type="submit">Guardar prenda</button>
            </form>
            <div id="prendas-mensaje" class="mensaje mensaje--exito" hidden></div>
            <div id="prendas-carga" class="mensaje mensaje--carga">Cargando prendas...</div>
            <div id="prendas-error" class="mensaje mensaje--error" hidden></div>
            <div id="prendas-tabla" class="tabla-contenedor" hidden></div>
        </section>
    </main>
    <script src="assets/js/admin.js"></script>
</body>
</html>
