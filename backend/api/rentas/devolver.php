<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/auth.php';

function responderDevolucion(int $codigoHttp, array $datos): void
{
    http_response_code($codigoHttp);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

function fechaDevolucion(?string $valor): string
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
        responderDevolucion(400, ['correcto' => false, 'mensaje' => 'La fecha de devolucion no es valida.']);
    }
    return $fecha->format('Y-m-d H:i:s');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderDevolucion(405, ['correcto' => false, 'mensaje' => 'Metodo no permitido.']);
}

exigirSesionAdministrativa(true);
$datos = json_decode(file_get_contents('php://input') ?: '', true);
if (!is_array($datos)) {
    responderDevolucion(400, ['correcto' => false, 'mensaje' => 'La solicitud debe enviarse en formato JSON valido.']);
}

$idRenta = filter_var($datos['id_renta'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$detallesEntrada = $datos['detalles'] ?? null;
if ($idRenta === false || !is_array($detallesEntrada) || count($detallesEntrada) === 0) {
    responderDevolucion(400, ['correcto' => false, 'mensaje' => 'Los datos de devolucion no son validos.']);
}

$fecha = fechaDevolucion($datos['fecha_devolucion_real'] ?? null);
$detalles = [];
foreach ($detallesEntrada as $detalle) {
    $idDetalle = filter_var($detalle['id_detalle'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $condicion = trim((string) ($detalle['condicion_devolucion'] ?? ''));
    $estadoFinal = trim((string) ($detalle['estado_final_prenda'] ?? ''));
    $observaciones = trim((string) ($detalle['observaciones'] ?? ''));
    if ($idDetalle === false || $condicion === '' || !in_array($estadoFinal, ['limpieza', 'reparacion'], true)) {
        responderDevolucion(400, ['correcto' => false, 'mensaje' => 'Cada prenda debe incluir condicion y estado final valido.']);
    }
    if (isset($detalles[$idDetalle])) {
        responderDevolucion(400, ['correcto' => false, 'mensaje' => 'No repitas detalles de devolucion.']);
    }
    $detalles[$idDetalle] = [
        'condicion' => $condicion,
        'estado_final' => $estadoFinal,
        'estado_detalle' => $estadoFinal === 'limpieza' ? 'devuelto' : 'con_incidencia',
        'observaciones' => $observaciones !== '' ? $observaciones : null,
    ];
}

$conexion = null;
try {
    $conexion = obtenerConexionPDO();
    $conexion->beginTransaction();

    $consultaRenta = $conexion->prepare('SELECT id_renta, estado FROM rentas WHERE id_renta = :id_renta LIMIT 1 FOR UPDATE');
    $consultaRenta->execute(['id_renta' => $idRenta]);
    $renta = $consultaRenta->fetch();
    if (!$renta) {
        $conexion->rollBack();
        responderDevolucion(404, ['correcto' => false, 'mensaje' => 'La renta no existe.']);
    }
    if (!in_array($renta['estado'], ['entregada', 'retrasada'], true)) {
        $conexion->rollBack();
        responderDevolucion(409, ['correcto' => false, 'mensaje' => 'Solo se pueden devolver rentas entregadas o retrasadas.']);
    }

    $consultaDetalles = $conexion->prepare('
        SELECT dr.id_detalle, dr.id_prenda, dr.estado_detalle
        FROM detalle_rentas dr
        WHERE dr.id_renta = :id_renta
        FOR UPDATE
    ');
    $consultaDetalles->execute(['id_renta' => $idRenta]);
    $detallesRenta = $consultaDetalles->fetchAll();
    if (count($detallesRenta) === 0 || count($detallesRenta) !== count($detalles)) {
        $conexion->rollBack();
        responderDevolucion(400, ['correcto' => false, 'mensaje' => 'Debes capturar la devolucion de todas las prendas.']);
    }

    $actualizarDetalle = $conexion->prepare('
        UPDATE detalle_rentas
        SET estado_detalle = :estado_detalle,
            condicion_devolucion = :condicion_devolucion,
            fecha_devolucion_real = :fecha_devolucion_real,
            observaciones = :observaciones,
            updated_at = CURRENT_TIMESTAMP
        WHERE id_detalle = :id_detalle AND id_renta = :id_renta AND estado_detalle = "entregado"
    ');
    $actualizarPrenda = $conexion->prepare('UPDATE prendas SET estado = :estado, updated_at = CURRENT_TIMESTAMP WHERE id_prenda = :id_prenda');

    foreach ($detallesRenta as $detalleRenta) {
        $idDetalle = (int) $detalleRenta['id_detalle'];
        if (!isset($detalles[$idDetalle])) {
            $conexion->rollBack();
            responderDevolucion(404, ['correcto' => false, 'mensaje' => 'Uno de los detalles no pertenece a la renta.']);
        }
        if ($detalleRenta['estado_detalle'] !== 'entregado') {
            $conexion->rollBack();
            responderDevolucion(409, ['correcto' => false, 'mensaje' => 'La devolucion ya fue registrada o no esta disponible.']);
        }
        $entrada = $detalles[$idDetalle];
        $actualizarDetalle->execute([
            'estado_detalle' => $entrada['estado_detalle'],
            'condicion_devolucion' => $entrada['condicion'],
            'fecha_devolucion_real' => $fecha,
            'observaciones' => $entrada['observaciones'],
            'id_detalle' => $idDetalle,
            'id_renta' => $idRenta,
        ]);
        $actualizarPrenda->execute([
            'estado' => $entrada['estado_final'],
            'id_prenda' => $detalleRenta['id_prenda'],
        ]);
        if ($actualizarDetalle->rowCount() !== 1 || $actualizarPrenda->rowCount() !== 1) {
            throw new RuntimeException('No fue posible actualizar la devolucion.');
        }
    }

    $actualizarRenta = $conexion->prepare('
        UPDATE rentas
        SET estado = "devuelta",
            devolucion_completa_real = :fecha,
            updated_at = CURRENT_TIMESTAMP
        WHERE id_renta = :id_renta AND estado IN ("entregada", "retrasada")
    ');
    $actualizarRenta->execute(['fecha' => $fecha, 'id_renta' => $idRenta]);
    if ($actualizarRenta->rowCount() !== 1) {
        throw new RuntimeException('No fue posible actualizar la renta.');
    }

    $conexion->commit();
    responderDevolucion(200, [
        'correcto' => true,
        'mensaje' => 'Devolucion registrada correctamente.',
        'id_renta' => $idRenta,
        'estado_renta' => 'devuelta',
        'fecha_devolucion_real' => $fecha,
    ]);
} catch (Throwable $error) {
    if ($conexion instanceof PDO && $conexion->inTransaction()) {
        $conexion->rollBack();
    }
    responderDevolucion(500, ['correcto' => false, 'mensaje' => 'No fue posible registrar la devolucion en este momento.']);
}
