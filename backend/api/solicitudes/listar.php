<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/auth.php';

function responderSolicitudes(int $codigoHttp, array $datos): void
{
    http_response_code($codigoHttp);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    responderSolicitudes(405, [
        'correcto' => false,
        'mensaje' => 'Metodo no permitido.',
    ]);
}

exigirSesionAdministrativa(true);

try {
    $conexion = obtenerConexionPDO();

    $consulta = $conexion->prepare("
        SELECT
            r.id_reservacion,
            r.folio,
            r.fecha_evento,
            r.fecha_inicio,
            r.fecha_fin,
            r.estado,
            r.created_at,
            c.nombres AS cliente_nombres,
            c.apellidos AS cliente_apellidos,
            c.telefono AS cliente_telefono,
            c.correo AS cliente_correo,
            p.id_prenda,
            p.codigo AS prenda_codigo,
            p.nombre AS prenda_nombre,
            cp.nombre AS categoria
        FROM reservaciones r
        INNER JOIN clientes c ON c.id_cliente = r.id_cliente
        INNER JOIN prendas p ON p.id_prenda = r.id_prenda
        INNER JOIN categorias_prendas cp ON cp.id_categoria = p.id_categoria
        ORDER BY
            CASE WHEN r.estado = 'pendiente' THEN 0 ELSE 1 END ASC,
            r.created_at DESC,
            r.id_reservacion DESC
    ");
    $consulta->execute();
    $solicitudes = $consulta->fetchAll();

    responderSolicitudes(200, [
        'correcto' => true,
        'total' => count($solicitudes),
        'solicitudes' => $solicitudes,
    ]);
} catch (Throwable $error) {
    responderSolicitudes(500, [
        'correcto' => false,
        'mensaje' => 'No fue posible consultar las solicitudes en este momento.',
    ]);
}
