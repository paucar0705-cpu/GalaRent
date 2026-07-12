<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/auth.php';
function responderRegistroPenalizacion(int $codigoHttp, array $datos): void { http_response_code($codigoHttp); echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { responderRegistroPenalizacion(405, ['correcto' => false, 'mensaje' => 'Metodo no permitido.']); }
$admin = exigirSesionAdministrativa(true);
$datos = json_decode(file_get_contents('php://input') ?: '', true);
if (!is_array($datos)) { responderRegistroPenalizacion(400, ['correcto' => false, 'mensaje' => 'La solicitud debe enviarse en formato JSON valido.']); }
$idRenta = filter_var($datos['id_renta'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$idDetalle = ($datos['id_detalle'] ?? '') === '' ? null : filter_var($datos['id_detalle'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$tipo = trim((string) ($datos['tipo'] ?? ''));
$descripcion = trim((string) ($datos['descripcion'] ?? ''));
$importe = filter_var($datos['importe'] ?? null, FILTER_VALIDATE_FLOAT);
$fecha = trim((string) ($datos['fecha'] ?? ''));
if ($fecha === '') { $fecha = date('Y-m-d H:i:s'); } else { $fecha = str_replace('T', ' ', $fecha); }
if ($idRenta === false || $idDetalle === false || !in_array($tipo, ['retraso', 'mancha', 'dano', 'rotura', 'perdida', 'faltante', 'otro'], true) || $descripcion === '' || $importe === false || $importe <= 0) {
    responderRegistroPenalizacion(400, ['correcto' => false, 'mensaje' => 'Los datos de la penalizacion no son validos.']);
}
try {
    $conexion = obtenerConexionPDO();
    $consultaRenta = $conexion->prepare('SELECT id_renta FROM rentas WHERE id_renta = :id_renta LIMIT 1');
    $consultaRenta->execute(['id_renta' => $idRenta]);
    if (!$consultaRenta->fetch()) { responderRegistroPenalizacion(404, ['correcto' => false, 'mensaje' => 'La renta no existe.']); }
    if ($idDetalle !== null) {
        $consultaDetalle = $conexion->prepare('SELECT id_detalle FROM detalle_rentas WHERE id_renta = :id_renta AND id_detalle = :id_detalle LIMIT 1');
        $consultaDetalle->execute(['id_renta' => $idRenta, 'id_detalle' => $idDetalle]);
        if (!$consultaDetalle->fetch()) { responderRegistroPenalizacion(404, ['correcto' => false, 'mensaje' => 'El detalle no pertenece a la renta.']); }
    }
    $insertar = $conexion->prepare('INSERT INTO penalizaciones (id_renta, id_detalle, id_usuario, tipo, descripcion, importe, fecha, estado) VALUES (:id_renta, :id_detalle, :id_usuario, :tipo, :descripcion, :importe, :fecha, "vigente")');
    $insertar->execute(['id_renta' => $idRenta, 'id_detalle' => $idDetalle, 'id_usuario' => $admin['id_usuario'], 'tipo' => $tipo, 'descripcion' => $descripcion, 'importe' => round((float) $importe, 2), 'fecha' => $fecha]);
    responderRegistroPenalizacion(200, ['correcto' => true, 'mensaje' => 'Penalizacion registrada correctamente.', 'id_penalizacion' => (int) $conexion->lastInsertId()]);
} catch (Throwable $error) { responderRegistroPenalizacion(500, ['correcto' => false, 'mensaje' => 'No fue posible registrar la penalizacion.']); }
