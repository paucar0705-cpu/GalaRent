<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/auth.php';

function responderCancelacionSolicitud(int $codigoHttp, array $datos): void
{
    http_response_code($codigoHttp);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

if (!in_array($_SERVER['REQUEST_METHOD'], ['PATCH', 'POST'], true)) {
    responderCancelacionSolicitud(405, [
        'correcto' => false,
        'mensaje' => 'Metodo no permitido.',
    ]);
}

$admin = exigirSesionAdministrativa(true);
$contenido = file_get_contents('php://input');
$datos = json_decode($contenido !== false ? $contenido : '', true);

if (!is_array($datos)) {
    responderCancelacionSolicitud(400, [
        'correcto' => false,
        'mensaje' => 'La solicitud debe enviarse en formato JSON valido.',
    ]);
}

$idReservacion = filter_var($datos['id_reservacion'] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);
$motivo = trim((string) ($datos['motivo'] ?? ''));

if ($idReservacion === false) {
    responderCancelacionSolicitud(400, [
        'correcto' => false,
        'mensaje' => 'El identificador de la solicitud no es valido.',
    ]);
}

if ($motivo === '') {
    responderCancelacionSolicitud(400, [
        'correcto' => false,
        'mensaje' => 'Captura el motivo de cancelacion.',
    ]);
}

$conexion = null;

try {
    $conexion = obtenerConexionPDO();
    $conexion->beginTransaction();

    $consultaSolicitud = $conexion->prepare("
        SELECT id_reservacion, estado, observaciones
        FROM reservaciones
        WHERE id_reservacion = :id_reservacion
        LIMIT 1
        FOR UPDATE
    ");
    $consultaSolicitud->execute(['id_reservacion' => $idReservacion]);
    $solicitud = $consultaSolicitud->fetch();

    if (!$solicitud) {
        $conexion->rollBack();
        responderCancelacionSolicitud(404, [
            'correcto' => false,
            'mensaje' => 'La solicitud no existe.',
        ]);
    }

    if ($solicitud['estado'] !== 'pendiente') {
        $conexion->rollBack();
        responderCancelacionSolicitud(409, [
            'correcto' => false,
            'mensaje' => 'Solo se pueden cancelar solicitudes pendientes.',
        ]);
    }

    $observacionesActuales = trim((string) ($solicitud['observaciones'] ?? ''));
    $motivoObservacion = 'Cancelacion administrativa: ' . $motivo;
    $observaciones = $observacionesActuales !== ''
        ? $observacionesActuales . PHP_EOL . $motivoObservacion
        : $motivoObservacion;

    $actualizarSolicitud = $conexion->prepare("
        UPDATE reservaciones
        SET
            estado = 'cancelada',
            id_usuario = :id_usuario,
            observaciones = :observaciones,
            motivo_cancelacion = :motivo_cancelacion,
            updated_at = CURRENT_TIMESTAMP
        WHERE id_reservacion = :id_reservacion
          AND estado = 'pendiente'
    ");
    $actualizarSolicitud->execute([
        'id_usuario' => $admin['id_usuario'],
        'observaciones' => $observaciones,
        'motivo_cancelacion' => $motivo,
        'id_reservacion' => $idReservacion,
    ]);

    $conexion->commit();

    responderCancelacionSolicitud(200, [
        'correcto' => true,
        'mensaje' => 'Solicitud cancelada correctamente.',
        'estado' => 'cancelada',
    ]);
} catch (Throwable $error) {
    if ($conexion instanceof PDO && $conexion->inTransaction()) {
        $conexion->rollBack();
    }

    responderCancelacionSolicitud(500, [
        'correcto' => false,
        'mensaje' => 'No fue posible cancelar la solicitud en este momento.',
    ]);
}
