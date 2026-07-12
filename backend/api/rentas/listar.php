<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/auth.php';

function responderListadoRentas(int $codigoHttp, array $datos): void
{
    http_response_code($codigoHttp);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    responderListadoRentas(405, [
        'correcto' => false,
        'mensaje' => 'Metodo no permitido.',
    ]);
}

exigirSesionAdministrativa(true);

try {
    $conexion = obtenerConexionPDO();

    $consulta = $conexion->prepare("
        SELECT
            r.id_renta,
            r.folio,
            CONCAT(c.nombres, ' ', c.apellidos) AS cliente,
            c.telefono AS cliente_telefono,
            r.entrega_prevista,
            r.devolucion_prevista,
            r.estado,
            r.subtotal,
            r.descuento,
            r.total_renta,
            r.deposito_requerido,
            r.created_at,
            COUNT(dr.id_detalle) AS cantidad_prendas
        FROM rentas r
        INNER JOIN clientes c ON c.id_cliente = r.id_cliente
        LEFT JOIN detalle_rentas dr ON dr.id_renta = r.id_renta
        GROUP BY
            r.id_renta,
            r.folio,
            c.nombres,
            c.apellidos,
            c.telefono,
            r.entrega_prevista,
            r.devolucion_prevista,
            r.estado,
            r.subtotal,
            r.descuento,
            r.total_renta,
            r.deposito_requerido,
            r.created_at
        ORDER BY
            CASE WHEN r.estado IN ('pendiente', 'confirmada', 'entregada', 'retrasada') THEN 0 ELSE 1 END ASC,
            r.created_at DESC,
            r.id_renta DESC
    ");
    $consulta->execute();
    $rentas = $consulta->fetchAll();

    responderListadoRentas(200, [
        'correcto' => true,
        'total' => count($rentas),
        'rentas' => $rentas,
    ]);
} catch (Throwable $error) {
    responderListadoRentas(500, [
        'correcto' => false,
        'mensaje' => 'No fue posible consultar las rentas en este momento.',
    ]);
}
