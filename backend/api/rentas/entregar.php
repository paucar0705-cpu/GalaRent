<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/auth.php';

function responderEntregaRenta(int $codigoHttp, array $datos): void
{
    http_response_code($codigoHttp);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

function normalizarFechaEntrega(?string $valor): string
{
    $valor = trim((string) $valor);

    if ($valor === '') {
        return date('Y-m-d H:i:s');
    }

    $valor = str_replace('T', ' ', $valor);
    $fecha = DateTimeImmutable::createFromFormat('Y-m-d H:i', $valor);
    $errores = DateTimeImmutable::getLastErrors();

    if (!$fecha || ($errores !== false && ($errores['warning_count'] > 0 || $errores['error_count'] > 0))) {
        $fecha = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $valor);
        $errores = DateTimeImmutable::getLastErrors();
    }

    if (!$fecha || ($errores !== false && ($errores['warning_count'] > 0 || $errores['error_count'] > 0))) {
        responderEntregaRenta(400, [
            'correcto' => false,
            'mensaje' => 'La fecha de entrega no es valida.',
        ]);
    }

    return $fecha->format('Y-m-d H:i:s');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderEntregaRenta(405, [
        'correcto' => false,
        'mensaje' => 'Metodo no permitido.',
    ]);
}

$admin = exigirSesionAdministrativa(true);
$contenido = file_get_contents('php://input');
$datos = json_decode($contenido !== false ? $contenido : '', true);

if (!is_array($datos)) {
    responderEntregaRenta(400, [
        'correcto' => false,
        'mensaje' => 'La solicitud debe enviarse en formato JSON valido.',
    ]);
}

$idRenta = filter_var($datos['id_renta'] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);
$detallesEntrada = $datos['detalles'] ?? null;

if ($idRenta === false || !is_array($detallesEntrada) || count($detallesEntrada) === 0) {
    responderEntregaRenta(400, [
        'correcto' => false,
        'mensaje' => 'Los datos de entrega no son validos.',
    ]);
}

$fechaEntregaReal = normalizarFechaEntrega($datos['fecha_entrega_real'] ?? null);
$detallesValidados = [];

foreach ($detallesEntrada as $detalle) {
    if (!is_array($detalle)) {
        responderEntregaRenta(400, [
            'correcto' => false,
            'mensaje' => 'Cada detalle de entrega debe ser valido.',
        ]);
    }

    $idDetalle = filter_var($detalle['id_detalle'] ?? null, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);
    $condicionEntrega = trim((string) ($detalle['condicion_entrega'] ?? ''));
    $observaciones = trim((string) ($detalle['observaciones'] ?? ''));

    if ($idDetalle === false || $condicionEntrega === '') {
        responderEntregaRenta(400, [
            'correcto' => false,
            'mensaje' => 'Cada prenda debe incluir condicion de entrega.',
        ]);
    }

    if (isset($detallesValidados[$idDetalle])) {
        responderEntregaRenta(400, [
            'correcto' => false,
            'mensaje' => 'No repitas detalles de entrega.',
        ]);
    }

    $detallesValidados[$idDetalle] = [
        'id_detalle' => $idDetalle,
        'condicion_entrega' => $condicionEntrega,
        'observaciones' => $observaciones !== '' ? $observaciones : null,
    ];
}

$conexion = null;

try {
    $conexion = obtenerConexionPDO();
    $conexion->beginTransaction();

    $consultaRenta = $conexion->prepare("
        SELECT id_renta, estado
        FROM rentas
        WHERE id_renta = :id_renta
        LIMIT 1
        FOR UPDATE
    ");
    $consultaRenta->execute(['id_renta' => $idRenta]);
    $renta = $consultaRenta->fetch();

    if (!$renta) {
        $conexion->rollBack();
        responderEntregaRenta(404, [
            'correcto' => false,
            'mensaje' => 'La renta no existe.',
        ]);
    }

    if ($renta['estado'] !== 'confirmada') {
        $conexion->rollBack();
        responderEntregaRenta(409, [
            'correcto' => false,
            'mensaje' => 'Solo se pueden entregar rentas confirmadas.',
        ]);
    }

    $consultaDetalles = $conexion->prepare("
        SELECT
            dr.id_detalle,
            dr.id_prenda,
            dr.estado_detalle,
            p.activo AS prenda_activa,
            p.estado AS prenda_estado
        FROM detalle_rentas dr
        INNER JOIN prendas p ON p.id_prenda = dr.id_prenda
        WHERE dr.id_renta = :id_renta
        FOR UPDATE
    ");
    $consultaDetalles->execute(['id_renta' => $idRenta]);
    $detallesRenta = $consultaDetalles->fetchAll();

    if (count($detallesRenta) === 0) {
        $conexion->rollBack();
        responderEntregaRenta(409, [
            'correcto' => false,
            'mensaje' => 'No se puede entregar una renta sin prendas.',
        ]);
    }

    if (count($detallesValidados) !== count($detallesRenta)) {
        $conexion->rollBack();
        responderEntregaRenta(400, [
            'correcto' => false,
            'mensaje' => 'Debes capturar la entrega de todas las prendas.',
        ]);
    }

    foreach ($detallesRenta as $detalleRenta) {
        $idDetalle = (int) $detalleRenta['id_detalle'];

        if (!isset($detallesValidados[$idDetalle])) {
            $conexion->rollBack();
            responderEntregaRenta(404, [
                'correcto' => false,
                'mensaje' => 'Uno de los detalles no pertenece a la renta.',
            ]);
        }

        if ($detalleRenta['estado_detalle'] !== 'reservado') {
            $conexion->rollBack();
            responderEntregaRenta(409, [
                'correcto' => false,
                'mensaje' => 'La renta ya tiene prendas entregadas o no disponibles para entrega.',
            ]);
        }

        if ((int) $detalleRenta['prenda_activa'] !== 1 || !in_array($detalleRenta['prenda_estado'], ['disponible', 'reservada'], true)) {
            $conexion->rollBack();
            responderEntregaRenta(409, [
                'correcto' => false,
                'mensaje' => 'Una prenda no esta fisicamente apta para entrega.',
            ]);
        }
    }

    $actualizarDetalle = $conexion->prepare("
        UPDATE detalle_rentas
        SET
            estado_detalle = 'entregado',
            fecha_entrega_real = :fecha_entrega_real,
            condicion_entrega = :condicion_entrega,
            observaciones = :observaciones,
            updated_at = CURRENT_TIMESTAMP
        WHERE id_detalle = :id_detalle
          AND id_renta = :id_renta
          AND estado_detalle = 'reservado'
    ");
    $actualizarPrenda = $conexion->prepare("
        UPDATE prendas
        SET
            estado = 'rentada',
            updated_at = CURRENT_TIMESTAMP
        WHERE id_prenda = :id_prenda
          AND activo = 1
    ");

    foreach ($detallesRenta as $detalleRenta) {
        $idDetalle = (int) $detalleRenta['id_detalle'];
        $entrada = $detallesValidados[$idDetalle];

        $actualizarDetalle->execute([
            'fecha_entrega_real' => $fechaEntregaReal,
            'condicion_entrega' => $entrada['condicion_entrega'],
            'observaciones' => $entrada['observaciones'],
            'id_detalle' => $idDetalle,
            'id_renta' => $idRenta,
        ]);
        $actualizarPrenda->execute(['id_prenda' => $detalleRenta['id_prenda']]);

        if ($actualizarDetalle->rowCount() !== 1 || $actualizarPrenda->rowCount() !== 1) {
            throw new RuntimeException('No fue posible actualizar la entrega.');
        }
    }

    $actualizarRenta = $conexion->prepare("
        UPDATE rentas
        SET
            estado = 'entregada',
            entrega_real = :entrega_real,
            id_usuario = :id_usuario,
            updated_at = CURRENT_TIMESTAMP
        WHERE id_renta = :id_renta
          AND estado = 'confirmada'
    ");
    $actualizarRenta->execute([
        'entrega_real' => $fechaEntregaReal,
        'id_usuario' => $admin['id_usuario'],
        'id_renta' => $idRenta,
    ]);

    if ($actualizarRenta->rowCount() !== 1) {
        throw new RuntimeException('No fue posible actualizar la renta.');
    }

    $conexion->commit();

    responderEntregaRenta(200, [
        'correcto' => true,
        'mensaje' => 'Entrega registrada correctamente.',
        'id_renta' => $idRenta,
        'estado_renta' => 'entregada',
        'fecha_entrega_real' => $fechaEntregaReal,
    ]);
} catch (Throwable $error) {
    if ($conexion instanceof PDO && $conexion->inTransaction()) {
        $conexion->rollBack();
    }

    responderEntregaRenta(500, [
        'correcto' => false,
        'mensaje' => 'No fue posible registrar la entrega en este momento.',
    ]);
}
