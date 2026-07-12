<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/auth.php';

function responderConversionRenta(int $codigoHttp, array $datos): void
{
    http_response_code($codigoHttp);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

function obtenerImporteOpcional(array $datos, string $campo, string $etiqueta): float
{
    if (!array_key_exists($campo, $datos) || $datos[$campo] === null || $datos[$campo] === '') {
        return 0.00;
    }

    $valor = filter_var($datos[$campo], FILTER_VALIDATE_FLOAT);

    if ($valor === false || $valor < 0) {
        responderConversionRenta(400, [
            'correcto' => false,
            'mensaje' => "El campo {$etiqueta} debe ser un importe valido.",
        ]);
    }

    return round((float) $valor, 2);
}

function generarFolioRenta(PDO $conexion): string
{
    for ($intento = 0; $intento < 10; $intento++) {
        $folio = 'REN-' . date('Ymd') . '-' . str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT);
        $consulta = $conexion->prepare('SELECT COUNT(*) AS total FROM rentas WHERE folio = :folio');
        $consulta->execute(['folio' => $folio]);
        $resultado = $consulta->fetch();

        if ((int) ($resultado['total'] ?? 0) === 0) {
            return $folio;
        }
    }

    throw new RuntimeException('No fue posible generar un folio unico.');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderConversionRenta(405, [
        'correcto' => false,
        'mensaje' => 'Metodo no permitido.',
    ]);
}

$admin = exigirSesionAdministrativa(true);
$contenido = file_get_contents('php://input');
$datos = json_decode($contenido !== false ? $contenido : '', true);

if (!is_array($datos)) {
    responderConversionRenta(400, [
        'correcto' => false,
        'mensaje' => 'La solicitud debe enviarse en formato JSON valido.',
    ]);
}

$idReservacion = filter_var($datos['id_reservacion'] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if ($idReservacion === false) {
    responderConversionRenta(400, [
        'correcto' => false,
        'mensaje' => 'El identificador de la solicitud no es valido.',
    ]);
}

$depositoRequerido = obtenerImporteOpcional($datos, 'deposito_requerido', 'deposito requerido');
$descuento = obtenerImporteOpcional($datos, 'descuento', 'descuento');
$observaciones = trim((string) ($datos['observaciones'] ?? ''));
$conexion = null;

try {
    $conexion = obtenerConexionPDO();
    $conexion->beginTransaction();

    $consultaSolicitud = $conexion->prepare("
        SELECT
            r.id_reservacion,
            r.id_cliente,
            r.id_prenda,
            r.id_tipo_evento,
            r.id_renta_generada,
            r.fecha_evento,
            r.fecha_inicio,
            r.fecha_fin,
            r.estado,
            c.activo AS cliente_activo,
            p.activo AS prenda_activa,
            p.estado AS prenda_estado,
            p.precio_renta
        FROM reservaciones r
        INNER JOIN clientes c ON c.id_cliente = r.id_cliente
        INNER JOIN prendas p ON p.id_prenda = r.id_prenda
        WHERE r.id_reservacion = :id_reservacion
        LIMIT 1
        FOR UPDATE
    ");
    $consultaSolicitud->execute(['id_reservacion' => $idReservacion]);
    $solicitud = $consultaSolicitud->fetch();

    if (!$solicitud) {
        $conexion->rollBack();
        responderConversionRenta(404, [
            'correcto' => false,
            'mensaje' => 'La solicitud no existe.',
        ]);
    }

    if ($solicitud['estado'] !== 'confirmada') {
        $conexion->rollBack();
        responderConversionRenta(409, [
            'correcto' => false,
            'mensaje' => 'Solo se pueden convertir solicitudes confirmadas.',
        ]);
    }

    if ($solicitud['id_renta_generada'] !== null) {
        $conexion->rollBack();
        responderConversionRenta(409, [
            'correcto' => false,
            'mensaje' => 'La solicitud ya fue convertida en renta.',
        ]);
    }

    if ((int) $solicitud['cliente_activo'] !== 1) {
        $conexion->rollBack();
        responderConversionRenta(409, [
            'correcto' => false,
            'mensaje' => 'El cliente no esta activo.',
        ]);
    }

    if ((int) $solicitud['prenda_activa'] !== 1 || !in_array($solicitud['prenda_estado'], ['disponible', 'reservada'], true)) {
        $conexion->rollBack();
        responderConversionRenta(409, [
            'correcto' => false,
            'mensaje' => 'La prenda no esta disponible para convertirse en renta.',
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
        INNER JOIN rentas re ON re.id_renta = dr.id_renta
        WHERE dr.id_prenda = :id_prenda
          AND re.estado IN ('pendiente', 'confirmada', 'entregada', 'retrasada')
          AND re.entrega_prevista <= :fecha_fin
          AND re.devolucion_prevista >= :fecha_inicio
    ");
    $consultaConflictoRenta->execute([
        'id_prenda' => $solicitud['id_prenda'],
        'fecha_inicio' => $solicitud['fecha_inicio'],
        'fecha_fin' => $solicitud['fecha_fin'],
    ]);
    $conflictoRenta = $consultaConflictoRenta->fetch();

    if ((int) ($conflictoReservacion['total'] ?? 0) > 0 || (int) ($conflictoRenta['total'] ?? 0) > 0) {
        $conexion->rollBack();
        responderConversionRenta(409, [
            'correcto' => false,
            'mensaje' => 'La prenda tiene conflicto de fechas.',
        ]);
    }

    $subtotal = round((float) $solicitud['precio_renta'], 2);

    if ($descuento > $subtotal) {
        $conexion->rollBack();
        responderConversionRenta(400, [
            'correcto' => false,
            'mensaje' => 'El descuento no puede ser mayor que el subtotal.',
        ]);
    }

    $folioRenta = generarFolioRenta($conexion);
    $totalRenta = round($subtotal - $descuento, 2);
    $estadoDeposito = $depositoRequerido > 0 ? 'pendiente' : 'no_requerido';
    $estadoRenta = 'confirmada';

    $crearRenta = $conexion->prepare("
        INSERT INTO rentas (
            folio,
            id_cliente,
            id_usuario,
            id_tipo_evento,
            fecha_evento,
            entrega_prevista,
            devolucion_prevista,
            estado,
            estado_financiero,
            subtotal,
            descuento,
            total_renta,
            deposito_requerido,
            estado_deposito,
            observaciones
        ) VALUES (
            :folio,
            :id_cliente,
            :id_usuario,
            :id_tipo_evento,
            :fecha_evento,
            :entrega_prevista,
            :devolucion_prevista,
            :estado,
            'pendiente',
            :subtotal,
            :descuento,
            :total_renta,
            :deposito_requerido,
            :estado_deposito,
            :observaciones
        )
    ");
    $crearRenta->execute([
        'folio' => $folioRenta,
        'id_cliente' => $solicitud['id_cliente'],
        'id_usuario' => $admin['id_usuario'],
        'id_tipo_evento' => $solicitud['id_tipo_evento'],
        'fecha_evento' => $solicitud['fecha_evento'],
        'entrega_prevista' => $solicitud['fecha_inicio'],
        'devolucion_prevista' => $solicitud['fecha_fin'],
        'estado' => $estadoRenta,
        'subtotal' => $subtotal,
        'descuento' => $descuento,
        'total_renta' => $totalRenta,
        'deposito_requerido' => $depositoRequerido,
        'estado_deposito' => $estadoDeposito,
        'observaciones' => $observaciones !== '' ? $observaciones : null,
    ]);
    $idRenta = (int) $conexion->lastInsertId();

    $crearDetalle = $conexion->prepare("
        INSERT INTO detalle_rentas (
            id_renta,
            id_prenda,
            precio_aplicado,
            estado_detalle,
            observaciones
        ) VALUES (
            :id_renta,
            :id_prenda,
            :precio_aplicado,
            'reservado',
            NULL
        )
    ");
    $crearDetalle->execute([
        'id_renta' => $idRenta,
        'id_prenda' => $solicitud['id_prenda'],
        'precio_aplicado' => $subtotal,
    ]);

    $actualizarReservacion = $conexion->prepare("
        UPDATE reservaciones
        SET
            estado = 'convertida',
            id_usuario = :id_usuario,
            id_renta_generada = :id_renta_generada,
            updated_at = CURRENT_TIMESTAMP
        WHERE id_reservacion = :id_reservacion
          AND estado = 'confirmada'
          AND id_renta_generada IS NULL
    ");
    $actualizarReservacion->execute([
        'id_usuario' => $admin['id_usuario'],
        'id_renta_generada' => $idRenta,
        'id_reservacion' => $idReservacion,
    ]);

    if ($actualizarReservacion->rowCount() !== 1) {
        throw new RuntimeException('No fue posible actualizar la solicitud.');
    }

    $conexion->commit();

    responderConversionRenta(200, [
        'correcto' => true,
        'mensaje' => 'Solicitud convertida en renta correctamente.',
        'id_renta' => $idRenta,
        'folio_renta' => $folioRenta,
        'estado_renta' => $estadoRenta,
    ]);
} catch (Throwable $error) {
    if ($conexion instanceof PDO && $conexion->inTransaction()) {
        $conexion->rollBack();
    }

    responderConversionRenta(500, [
        'correcto' => false,
        'mensaje' => 'No fue posible convertir la solicitud en renta en este momento.',
    ]);
}
