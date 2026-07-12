<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../config/database.php';

try {
    $conexion = obtenerConexionPDO();

    $sql = "
        SELECT
            p.id_prenda,
            p.codigo,
            p.nombre,
            p.descripcion,
            p.precio_renta,
            p.estado,
            cp.nombre AS categoria,
            t.nombre AS talla,
            c.nombre AS color,
            te.nombre AS tipo_evento,
            fp.ruta_archivo AS fotografia_principal,
            fp.texto_alternativo AS fotografia_texto_alternativo
        FROM prendas p
        INNER JOIN categorias_prendas cp ON cp.id_categoria = p.id_categoria
        LEFT JOIN tallas t ON t.id_talla = p.id_talla
        LEFT JOIN colores c ON c.id_color = p.id_color
        LEFT JOIN tipos_evento te ON te.id_tipo_evento = p.id_tipo_evento
        LEFT JOIN (
            SELECT f1.id_prenda, f1.ruta_archivo, f1.texto_alternativo
            FROM fotos_prendas f1
            INNER JOIN (
                SELECT id_prenda, MIN(id_foto) AS id_foto
                FROM fotos_prendas
                WHERE activo = 1 AND es_principal = 1
                GROUP BY id_prenda
            ) f2 ON f2.id_foto = f1.id_foto
        ) fp ON fp.id_prenda = p.id_prenda
        WHERE p.activo = 1
        ORDER BY p.nombre ASC
    ";

    $consulta = $conexion->prepare($sql);
    $consulta->execute();
    $prendas = $consulta->fetchAll();

    echo json_encode([
        'correcto' => true,
        'total' => count($prendas),
        'prendas' => $prendas,
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
} catch (Throwable $error) {
    http_response_code(500);

    echo json_encode([
        'correcto' => false,
        'mensaje' => 'No fue posible consultar el catalogo en este momento.',
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
