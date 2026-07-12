<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/auth.php';

function responderDetalleSolicitud(int $codigoHttp, array $datos): void
{
    http_response_code($codigoHttp);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    responderDetalleSolicitud(405, [
        'correcto' => false,
        'mensaje' => 'Metodo no permitido.',
    ]);
}

exigirSesionAdministrativa(true);

$idReservacion = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if ($idReservacion === false || $idReservacion === null) {
    responderDetalleSolicitud(400, [
        'correcto' => false,
        'mensaje' => 'El identificador de la solicitud no es valido.',
        'solicitud' => null,
    ]);
}

try {
    $conexion = obtenerConexionPDO();

    $consulta = $conexion->prepare("
        SELECT
            r.id_reservacion,
            r.folio,
            r.estado,
            r.fecha_inicio,
            r.fecha_fin,
            r.fecha_evento,
            r.observaciones,
            r.created_at,
            c.id_cliente,
            c.nombres AS cliente_nombres,
            c.apellidos AS cliente_apellidos,
            c.telefono AS cliente_telefono,
            c.correo AS cliente_correo,
            p.id_prenda,
            p.codigo AS prenda_codigo,
            p.nombre AS prenda_nombre,
            p.descripcion AS prenda_descripcion,
            p.precio_renta,
            p.estado AS prenda_estado,
            cp.nombre AS categoria,
            t.nombre AS talla,
            co.nombre AS color,
            te.nombre AS tipo_evento,
            fp.ruta_archivo AS fotografia_principal,
            fp.texto_alternativo AS fotografia_texto_alternativo
        FROM reservaciones r
        INNER JOIN clientes c ON c.id_cliente = r.id_cliente
        INNER JOIN prendas p ON p.id_prenda = r.id_prenda
        INNER JOIN categorias_prendas cp ON cp.id_categoria = p.id_categoria
        LEFT JOIN tallas t ON t.id_talla = p.id_talla
        LEFT JOIN colores co ON co.id_color = p.id_color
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
        WHERE r.id_reservacion = :id_reservacion
        LIMIT 1
    ");
    $consulta->execute(['id_reservacion' => $idReservacion]);
    $solicitud = $consulta->fetch();

    if (!$solicitud) {
        responderDetalleSolicitud(404, [
            'correcto' => false,
            'mensaje' => 'La solicitud no existe.',
            'solicitud' => null,
        ]);
    }

    responderDetalleSolicitud(200, [
        'correcto' => true,
        'mensaje' => 'Solicitud encontrada.',
        'solicitud' => $solicitud,
    ]);
} catch (Throwable $error) {
    responderDetalleSolicitud(500, [
        'correcto' => false,
        'mensaje' => 'No fue posible consultar la solicitud en este momento.',
        'solicitud' => null,
    ]);
}
