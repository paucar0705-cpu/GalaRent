<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/auth.php';

function responderDetalleRenta(int $codigoHttp, array $datos): void
{
    http_response_code($codigoHttp);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    responderDetalleRenta(405, [
        'correcto' => false,
        'mensaje' => 'Metodo no permitido.',
    ]);
}

exigirSesionAdministrativa(true);

$idRenta = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if ($idRenta === false || $idRenta === null) {
    responderDetalleRenta(400, [
        'correcto' => false,
        'mensaje' => 'El identificador de la renta no es valido.',
        'renta' => null,
    ]);
}

try {
    $conexion = obtenerConexionPDO();

    $consultaRenta = $conexion->prepare("
        SELECT
            r.id_renta,
            r.folio,
            r.id_cliente,
            r.id_usuario,
            r.id_tipo_evento,
            r.fecha_evento,
            r.entrega_prevista,
            r.devolucion_prevista,
            r.entrega_real,
            r.devolucion_completa_real,
            r.estado,
            r.estado_financiero,
            r.subtotal,
            r.descuento,
            r.total_renta,
            r.deposito_requerido,
            r.estado_deposito,
            r.observaciones,
            r.created_at,
            r.updated_at,
            c.nombres AS cliente_nombres,
            c.apellidos AS cliente_apellidos,
            c.telefono AS cliente_telefono,
            c.correo AS cliente_correo,
            u.nombres AS usuario_nombres,
            u.apellidos AS usuario_apellidos,
            u.nombre_usuario,
            te.nombre AS tipo_evento
        FROM rentas r
        INNER JOIN clientes c ON c.id_cliente = r.id_cliente
        INNER JOIN usuarios u ON u.id_usuario = r.id_usuario
        LEFT JOIN tipos_evento te ON te.id_tipo_evento = r.id_tipo_evento
        WHERE r.id_renta = :id_renta
        LIMIT 1
    ");
    $consultaRenta->execute(['id_renta' => $idRenta]);
    $renta = $consultaRenta->fetch();

    if (!$renta) {
        responderDetalleRenta(404, [
            'correcto' => false,
            'mensaje' => 'La renta no existe.',
            'renta' => null,
        ]);
    }

    $consultaPrendas = $conexion->prepare("
        SELECT
            dr.id_detalle,
            dr.id_prenda,
            dr.precio_aplicado,
            dr.estado_detalle,
            dr.condicion_entrega,
            dr.condicion_devolucion,
            dr.fecha_entrega_real,
            dr.fecha_devolucion_real,
            dr.observaciones,
            p.codigo AS prenda_codigo,
            p.nombre AS prenda_nombre,
            cp.nombre AS categoria,
            t.nombre AS talla,
            co.nombre AS color,
            fp.ruta_archivo AS fotografia_principal,
            fp.texto_alternativo AS fotografia_texto_alternativo
        FROM detalle_rentas dr
        INNER JOIN prendas p ON p.id_prenda = dr.id_prenda
        INNER JOIN categorias_prendas cp ON cp.id_categoria = p.id_categoria
        LEFT JOIN tallas t ON t.id_talla = p.id_talla
        LEFT JOIN colores co ON co.id_color = p.id_color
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
        WHERE dr.id_renta = :id_renta
        ORDER BY dr.id_detalle ASC
    ");
    $consultaPrendas->execute(['id_renta' => $idRenta]);
    $prendas = $consultaPrendas->fetchAll();

    $consultaPagos = $conexion->prepare("
        SELECT
            p.id_pago,
            p.fecha_pago,
            p.tipo,
            p.importe,
            p.referencia,
            p.estado,
            p.observaciones,
            mp.nombre AS metodo_pago
        FROM pagos p
        INNER JOIN metodos_pago mp ON mp.id_metodo_pago = p.id_metodo_pago
        WHERE p.id_renta = :id_renta
        ORDER BY p.fecha_pago DESC, p.id_pago DESC
    ");
    $consultaPagos->execute(['id_renta' => $idRenta]);
    $pagos = $consultaPagos->fetchAll();

    $consultaPenalizaciones = $conexion->prepare("
        SELECT
            id_penalizacion,
            id_detalle,
            tipo,
            descripcion,
            importe,
            fecha,
            estado
        FROM penalizaciones
        WHERE id_renta = :id_renta
        ORDER BY fecha DESC, id_penalizacion DESC
    ");
    $consultaPenalizaciones->execute(['id_renta' => $idRenta]);
    $penalizaciones = $consultaPenalizaciones->fetchAll();

    $totalPagadoVigente = 0.00;
    foreach ($pagos as $pago) {
        if ($pago['estado'] === 'vigente' && in_array($pago['tipo'], ['anticipo', 'abono', 'liquidacion'], true)) {
            $totalPagadoVigente += (float) $pago['importe'];
        }
    }

    $totalPenalizacionesVigentes = 0.00;
    foreach ($penalizaciones as $penalizacion) {
        if ($penalizacion['estado'] === 'vigente') {
            $totalPenalizacionesVigentes += (float) $penalizacion['importe'];
        }
    }

    $saldoPendiente = max(0, ((float) $renta['total_renta'] + $totalPenalizacionesVigentes) - $totalPagadoVigente);

    responderDetalleRenta(200, [
        'correcto' => true,
        'mensaje' => 'Renta encontrada.',
        'renta' => $renta,
        'prendas' => $prendas,
        'pagos' => $pagos,
        'penalizaciones' => $penalizaciones,
        'resumen' => [
            'total_pagado_vigente' => round($totalPagadoVigente, 2),
            'total_penalizaciones_vigentes' => round($totalPenalizacionesVigentes, 2),
            'saldo_pendiente' => round($saldoPendiente, 2),
        ],
    ]);
} catch (Throwable $error) {
    responderDetalleRenta(500, [
        'correcto' => false,
        'mensaje' => 'No fue posible consultar la renta en este momento.',
        'renta' => null,
    ]);
}
