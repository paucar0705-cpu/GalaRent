<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../config/database.php';

function responderJson(int $codigoHttp, array $datos): void
{
    http_response_code($codigoHttp);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

function obtenerTextoObligatorio(array $datos, string $campo, string $etiqueta): string
{
    $valor = trim((string) ($datos[$campo] ?? ''));

    if ($valor === '') {
        responderJson(400, [
            'correcto' => false,
            'mensaje' => "El campo {$etiqueta} es obligatorio.",
        ]);
    }

    return $valor;
}

function obtenerFechaValida(array $datos, string $campo, string $etiqueta): string
{
    $valor = obtenerTextoObligatorio($datos, $campo, $etiqueta);
    $fecha = DateTimeImmutable::createFromFormat('Y-m-d', $valor);
    $errores = DateTimeImmutable::getLastErrors();

    if (!$fecha || ($errores !== false && ($errores['warning_count'] > 0 || $errores['error_count'] > 0))) {
        responderJson(400, [
            'correcto' => false,
            'mensaje' => "El campo {$etiqueta} debe tener una fecha valida.",
        ]);
    }

    return $valor;
}

function generarFolioReservacion(PDO $conexion): string
{
    for ($intento = 0; $intento < 10; $intento++) {
        $folio = 'SOL-' . date('Ymd') . '-' . str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT);

        $consulta = $conexion->prepare('SELECT COUNT(*) AS total FROM reservaciones WHERE folio = :folio');
        $consulta->execute(['folio' => $folio]);
        $resultado = $consulta->fetch();

        if ((int) ($resultado['total'] ?? 0) === 0) {
            return $folio;
        }
    }

    throw new RuntimeException('No fue posible generar un folio unico.');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderJson(405, [
        'correcto' => false,
        'mensaje' => 'Metodo no permitido.',
    ]);
}

$contenido = file_get_contents('php://input');
$datos = json_decode($contenido !== false ? $contenido : '', true);

if (!is_array($datos)) {
    responderJson(400, [
        'correcto' => false,
        'mensaje' => 'La solicitud debe enviarse en formato JSON valido.',
    ]);
}

$idPrenda = filter_var($datos['id_prenda'] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if ($idPrenda === false) {
    responderJson(400, [
        'correcto' => false,
        'mensaje' => 'La prenda seleccionada no es valida.',
    ]);
}

$nombres = obtenerTextoObligatorio($datos, 'nombres', 'nombres');
$apellidos = obtenerTextoObligatorio($datos, 'apellidos', 'apellidos');
$telefono = obtenerTextoObligatorio($datos, 'telefono', 'telefono');
$correo = obtenerTextoObligatorio($datos, 'correo', 'correo');
$fechaEvento = obtenerFechaValida($datos, 'fecha_evento', 'fecha del evento');
$fechaInicio = obtenerFechaValida($datos, 'fecha_inicio', 'fecha de inicio');
$fechaFin = obtenerFechaValida($datos, 'fecha_fin', 'fecha de devolucion');
$observaciones = trim((string) ($datos['observaciones'] ?? ''));

if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    responderJson(400, [
        'correcto' => false,
        'mensaje' => 'El correo no tiene un formato valido.',
    ]);
}

if ($fechaInicio > $fechaFin) {
    responderJson(400, [
        'correcto' => false,
        'mensaje' => 'La fecha de inicio no puede ser posterior a la fecha de devolucion.',
    ]);
}

$conexion = null;

try {
    $conexion = obtenerConexionPDO();
    $conexion->beginTransaction();

    $consultaPrenda = $conexion->prepare("
        SELECT id_prenda, id_tipo_evento, precio_renta
        FROM prendas
        WHERE id_prenda = :id_prenda
          AND activo = 1
        LIMIT 1
    ");
    $consultaPrenda->execute(['id_prenda' => $idPrenda]);
    $prenda = $consultaPrenda->fetch();

    if (!$prenda) {
        $conexion->rollBack();
        responderJson(404, [
            'correcto' => false,
            'mensaje' => 'La prenda seleccionada no existe o no esta disponible.',
        ]);
    }

    $consultaConflictoReservacion = $conexion->prepare("
        SELECT COUNT(*) AS total
        FROM reservaciones
        WHERE id_prenda = :id_prenda
          AND estado IN ('pendiente', 'confirmada')
          AND fecha_inicio <= :fecha_fin
          AND fecha_fin >= :fecha_inicio
    ");
    $consultaConflictoReservacion->execute([
        'id_prenda' => $idPrenda,
        'fecha_inicio' => $fechaInicio,
        'fecha_fin' => $fechaFin,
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
        'id_prenda' => $idPrenda,
        'fecha_inicio' => $fechaInicio,
        'fecha_fin' => $fechaFin,
    ]);
    $conflictoRenta = $consultaConflictoRenta->fetch();

    if ((int) ($conflictoReservacion['total'] ?? 0) > 0 || (int) ($conflictoRenta['total'] ?? 0) > 0) {
        $conexion->rollBack();
        responderJson(409, [
            'correcto' => false,
            'mensaje' => 'La prenda ya tiene una solicitud o renta en las fechas seleccionadas.',
        ]);
    }

    $consultaCliente = $conexion->prepare("
        SELECT id_cliente
        FROM clientes
        WHERE correo = :correo
           OR telefono = :telefono
        ORDER BY id_cliente ASC
        LIMIT 1
    ");
    $consultaCliente->execute([
        'correo' => $correo,
        'telefono' => $telefono,
    ]);
    $cliente = $consultaCliente->fetch();

    if ($cliente) {
        $idCliente = (int) $cliente['id_cliente'];
    } else {
        $crearCliente = $conexion->prepare("
            INSERT INTO clientes (
                nombres,
                apellidos,
                telefono,
                correo,
                activo
            ) VALUES (
                :nombres,
                :apellidos,
                :telefono,
                :correo,
                1
            )
        ");
        $crearCliente->execute([
            'nombres' => $nombres,
            'apellidos' => $apellidos,
            'telefono' => $telefono,
            'correo' => $correo,
        ]);
        $idCliente = (int) $conexion->lastInsertId();
    }

    $folio = generarFolioReservacion($conexion);

    $crearReservacion = $conexion->prepare("
        INSERT INTO reservaciones (
            folio,
            id_cliente,
            id_prenda,
            id_usuario,
            id_tipo_evento,
            id_renta_generada,
            fecha_evento,
            fecha_inicio,
            fecha_fin,
            estado,
            precio_acordado,
            anticipo_requerido,
            vence_en,
            observaciones
        ) VALUES (
            :folio,
            :id_cliente,
            :id_prenda,
            NULL,
            :id_tipo_evento,
            NULL,
            :fecha_evento,
            :fecha_inicio,
            :fecha_fin,
            'pendiente',
            :precio_acordado,
            0.00,
            NULL,
            :observaciones
        )
    ");
    $crearReservacion->execute([
        'folio' => $folio,
        'id_cliente' => $idCliente,
        'id_prenda' => $idPrenda,
        'id_tipo_evento' => $prenda['id_tipo_evento'],
        'fecha_evento' => $fechaEvento,
        'fecha_inicio' => $fechaInicio,
        'fecha_fin' => $fechaFin,
        'precio_acordado' => $prenda['precio_renta'],
        'observaciones' => $observaciones !== '' ? $observaciones : null,
    ]);

    $idReservacion = (int) $conexion->lastInsertId();
    $conexion->commit();

    responderJson(200, [
        'correcto' => true,
        'mensaje' => 'Solicitud recibida correctamente.',
        'folio' => $folio,
        'id_reservacion' => $idReservacion,
    ]);
} catch (Throwable $error) {
    if ($conexion instanceof PDO && $conexion->inTransaction()) {
        $conexion->rollBack();
    }

    responderJson(500, [
        'correcto' => false,
        'mensaje' => 'No fue posible registrar la solicitud en este momento.',
    ]);
}
