<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if ($id === false || $id === null) {
    http_response_code(400);

    echo json_encode([
        'correcto' => false,
        'mensaje' => 'El identificador de la prenda no es valido.',
        'prenda' => null,
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

try {
    $conexion = obtenerConexionPDO();

    $sqlPrenda = "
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
            te.nombre AS tipo_evento
        FROM prendas p
        INNER JOIN categorias_prendas cp ON cp.id_categoria = p.id_categoria
        LEFT JOIN tallas t ON t.id_talla = p.id_talla
        LEFT JOIN colores c ON c.id_color = p.id_color
        LEFT JOIN tipos_evento te ON te.id_tipo_evento = p.id_tipo_evento
        WHERE p.id_prenda = :id_prenda
          AND p.activo = 1
        LIMIT 1
    ";

    $consultaPrenda = $conexion->prepare($sqlPrenda);
    $consultaPrenda->execute(['id_prenda' => $id]);
    $prenda = $consultaPrenda->fetch();

    if (!$prenda) {
        http_response_code(404);

        echo json_encode([
            'correcto' => false,
            'mensaje' => 'La prenda solicitada no existe o no esta disponible.',
            'prenda' => null,
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    $sqlFotos = "
        SELECT
            id_foto,
            ruta_archivo,
            texto_alternativo,
            es_principal,
            orden_visual
        FROM fotos_prendas
        WHERE id_prenda = :id_prenda
          AND activo = 1
        ORDER BY es_principal DESC, orden_visual ASC, id_foto ASC
    ";

    $consultaFotos = $conexion->prepare($sqlFotos);
    $consultaFotos->execute(['id_prenda' => $id]);
    $prenda['fotografias'] = $consultaFotos->fetchAll();

    echo json_encode([
        'correcto' => true,
        'mensaje' => 'Prenda encontrada.',
        'prenda' => $prenda,
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
} catch (Throwable $error) {
    http_response_code(500);

    echo json_encode([
        'correcto' => false,
        'mensaje' => 'No fue posible consultar la prenda en este momento.',
        'prenda' => null,
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
