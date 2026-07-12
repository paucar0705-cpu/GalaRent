<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/auth.php';

function responderRegistroPago(int $codigoHttp, array $datos): void
{
    http_response_code($codigoHttp);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

function fechaPago(?string $valor): string
{
    $valor = trim((string) $valor);
    if ($valor === '') {
        return date('Y-m-d H:i:s');
    }
    $valor = str_replace('T', ' ', $valor);
    $fecha = DateTimeImmutable::createFromFormat('Y-m-d H:i', $valor) ?: DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $valor);
    if (!$fecha) {
        responderRegistroPago(400, ['correcto' => false, 'mensaje' => 'La fecha de pago no es valida.']);
    }
    return $fecha->format('Y-m-d H:i:s');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderRegistroPago(405, ['correcto' => false, 'mensaje' => 'Metodo no permitido.']);
}
$admin = exigirSesionAdministrativa(true);
$datos = json_decode(file_get_contents('php://input') ?: '', true);
if (!is_array($datos)) {
    responderRegistroPago(400, ['correcto' => false, 'mensaje' => 'La solicitud debe enviarse en formato JSON valido.']);
}

$idRenta = filter_var($datos['id_renta'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$idMetodoPago = filter_var($datos['id_metodo_pago'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$tipo = trim((string) ($datos['tipo'] ?? ''));
$importe = filter_var($datos['importe'] ?? null, FILTER_VALIDATE_FLOAT);
$fecha = fechaPago($datos['fecha_pago'] ?? null);
$observaciones = trim((string) ($datos['observaciones'] ?? ''));
if ($idRenta === false || $idMetodoPago === false || !in_array($tipo, ['anticipo', 'abono', 'liquidacion', 'deposito', 'devolucion_deposito'], true) || $importe === false || $importe <= 0) {
    responderRegistroPago(400, ['correcto' => false, 'mensaje' => 'Los datos del pago no son validos.']);
}

try {
    $conexion = obtenerConexionPDO();
    $consultaRenta = $conexion->prepare('SELECT id_renta, total_renta, deposito_requerido FROM rentas WHERE id_renta = :id_renta LIMIT 1');
    $consultaRenta->execute(['id_renta' => $idRenta]);
    $renta = $consultaRenta->fetch();
    if (!$renta) {
        responderRegistroPago(404, ['correcto' => false, 'mensaje' => 'La renta no existe.']);
    }

    $consultaResumen = $conexion->prepare('
        SELECT
            COALESCE(SUM(CASE WHEN tipo IN ("anticipo", "abono", "liquidacion") AND estado = "vigente" THEN importe ELSE 0 END), 0) AS pagos_renta,
            COALESCE(SUM(CASE WHEN tipo = "deposito" AND estado = "vigente" THEN importe ELSE 0 END), 0) AS deposito_recibido,
            COALESCE(SUM(CASE WHEN tipo = "devolucion_deposito" AND estado = "vigente" THEN importe ELSE 0 END), 0) AS deposito_devuelto
        FROM pagos
        WHERE id_renta = :id_renta
    ');
    $consultaResumen->execute(['id_renta' => $idRenta]);
    $resumen = $consultaResumen->fetch();
    $consultaPenalizaciones = $conexion->prepare('SELECT COALESCE(SUM(importe), 0) AS total FROM penalizaciones WHERE id_renta = :id_renta AND estado = "vigente"');
    $consultaPenalizaciones->execute(['id_renta' => $idRenta]);
    $penalizaciones = $consultaPenalizaciones->fetch();
    $saldo = ((float) $renta['total_renta'] + (float) $penalizaciones['total']) - (float) $resumen['pagos_renta'];
    if (in_array($tipo, ['anticipo', 'abono', 'liquidacion'], true) && $importe > $saldo) {
        responderRegistroPago(409, ['correcto' => false, 'mensaje' => 'El pago no puede ser mayor que el saldo pendiente.']);
    }
    $depositoDisponible = (float) $resumen['deposito_recibido'] - (float) $resumen['deposito_devuelto'];
    if ($tipo === 'devolucion_deposito' && $importe > $depositoDisponible) {
        responderRegistroPago(409, ['correcto' => false, 'mensaje' => 'La devolucion de deposito supera el deposito disponible.']);
    }

    $insertar = $conexion->prepare('
        INSERT INTO pagos (id_renta, id_usuario, id_metodo_pago, fecha_pago, tipo, importe, referencia, estado, observaciones)
        VALUES (:id_renta, :id_usuario, :id_metodo_pago, :fecha_pago, :tipo, :importe, :referencia, "vigente", :observaciones)
    ');
    $referencia = 'PAG-' . date('YmdHis') . '-' . random_int(100, 999);
    $insertar->execute([
        'id_renta' => $idRenta,
        'id_usuario' => $admin['id_usuario'],
        'id_metodo_pago' => $idMetodoPago,
        'fecha_pago' => $fecha,
        'tipo' => $tipo,
        'importe' => round((float) $importe, 2),
        'referencia' => $referencia,
        'observaciones' => $observaciones !== '' ? $observaciones : null,
    ]);
    responderRegistroPago(200, ['correcto' => true, 'mensaje' => 'Movimiento registrado correctamente.', 'id_pago' => (int) $conexion->lastInsertId()]);
} catch (Throwable $error) {
    responderRegistroPago(500, ['correcto' => false, 'mensaje' => 'No fue posible registrar el movimiento.']);
}
