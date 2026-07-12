<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/auth.php';

function responderConfirmacionSolicitud(int $codigoHttp, array $datos): void
{
    http_response_code($codigoHttp);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

if (!in_array($_SERVER['REQUEST_METHOD'], ['PATCH', 'POST'], true)) {
    responderConfirmacionSolicitud(405, [
        'correcto' => false,
        'mensaje' => 'Metodo no permitido.',
    ]);
}

$admin = exigirSesionAdministrativa(true);
$contenido = file_get_contents('php://input');
$datos = json_decode($contenido !== false ? $contenido : '', true);

if (!is_array($datos)) {
    responderConfirmacionSolicitud(400, [
        'correcto' => false,
        'mensaje' => 'La solicitud debe enviarse en formato JSON valido.',
    ]);
}

$idReservacion = filter_var($datos['id_reservacion'] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if ($idReservacion === false) {
    responderConfirmacionSolicitud(400, [
        'correcto' => false,
        'mensaje' => 'El identificador de la solicitud no es valido.',
    ]);
}

$conexion = null;

try {
    $conexion = obtenerConexionPDO();
    $conexion->beginTransaction();

    $consultaSolicitud = $conexion->prepare("
        SELECT
            r.id_reservacion,
            r.id_prenda,
            r.fecha_inicio,
            r.fecha_fin,
            r.estado,
            p.activo AS prenda_activa
        FROM reservaciones r
        INNER JOIN prendas p ON p.id_prenda = r.id_prenda
        WHERE r.id_reservacion = :id_reservacion
        LIMIT 1
        FOR UPDATE
    ");
    $consultaSolicitud->execute(['id_reservacion' => $idReservacion]);
    $solicitud = $consultaSolicitud->fetch();

    if (!$solicitud) {
        $conexion->rollBack();
        responderConfirmacionSolicitud(404, [
            'correcto' => false,
            'mensaje' => 'La solicitud no existe.',
        ]);
    }

    if ($solicitud['estado'] !== 'pendiente') {
        $conexion->rollBack();
        responderConfirmacionSolicitud(409, [
            'correcto' => false,
            'mensaje' => 'Solo se pueden confirmar solicitudes pendientes.',
        ]);
    }

    if ((int) $solicitud['prenda_activa'] !== 1) {
        $conexion->rollBack();
        responderConfirmacionSolicitud(409, [
            'correcto' => false,
            'mensaje' => 'La prenda ya no esta activa.',
        ]);
    }

    $consultaConflictoReservacion = $conexion->prepare("
        SELECT COUNT(*) AS total
        FROM reservaciones
        WHERE id_prenda = :id_prenda
          AND id_reservacion <> :id_reservacion
          AND estado IN ('pendiente', 'confirmada')
          AND fecha_inicio <= :fecha_fin
          AND fecha_fin >= :fecha_inicio
    ");
    $consultaConflictoReservacion->execute([
        'id_prenda' => $solicitud['id_prenda'],
        'id_reservacion' => $idReservacion,
        'fecha_inicio' => $solicitud['fecha_inicio'],
        'fecha_fin' => $solicitud['fecha_fin'],
    ]);
    $conflictoReservacion = $consultaConflictoReservacion->fetch();

    $consultaConflictoRenta = $conexion->prepare("
        SELECT COUNT(*) AS total
        FROM detalle_rentas dr
        INNER JOIN rentas r ON r.id_renta = dr.id_renta
        WHERE dr.id_prenda = :id_prenda
          AND r.estado IN ('pendiente', 'confirmada', 'entregada', 'retrasada')
          AND r.entrega_prevista <= :fecha_fin
          AND r.devolucion_prevista >= :fecha_inicio
    ");
    $consultaConflictoRenta->execute([
        'id_prenda' => $solicitud['id_prenda'],
        'fecha_inicio' => $solicitud['fecha_inicio'],
        'fecha_fin' => $solicitud['fecha_fin'],
    ]);
    $conflictoRenta = $consultaConflictoRenta->fetch();

    if ((int) ($conflictoReservacion['total'] ?? 0) > 0 || (int) ($conflictoRenta['total'] ?? 0) > 0) {
        $conexion->rollBack();
        responderConfirmacionSolicitud(409, [
            'correcto' => false,
            'mensaje' => 'La prenda tiene conflicto de fechas.',
        ]);
    }

    $actualizarSolicitud = $conexion->prepare("
        UPDATE reservaciones
        SET
            estado = 'confirmada',
            id_usuario = :id_usuario,
            updated_at = CURRENT_TIMESTAMP
        WHERE id_reservacion = :id_reservacion
          AND estado = 'pendiente'
    ");
    $actualizarSolicitud->execute([
        'id_usuario' => $admin['id_usuario'],
        'id_reservacion' => $idReservacion,
    ]);

    $conexion->commit();

    responderConfirmacionSolicitud(200, [
        'correcto' => true,
        'mensaje' => 'Solicitud confirmada correctamente.',
        'estado' => 'confirmada',
    ]);
} catch (Throwable $error) {
    if ($conexion instanceof PDO && $conexion->inTransaction()) {
        $conexion->rollBack();
    }

    responderConfirmacionSolicitud(500, [
        'correcto' => false,
        'mensaje' => 'No fue posible confirmar la solicitud en este momento.',
    ]);
}
