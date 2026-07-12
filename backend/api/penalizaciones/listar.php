<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/auth.php';
function responderListaPenalizaciones(int $codigoHttp, array $datos): void { http_response_code($codigoHttp); echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'GET') { responderListaPenalizaciones(405, ['correcto' => false, 'mensaje' => 'Metodo no permitido.']); }
exigirSesionAdministrativa(true);
$idRenta = filter_input(INPUT_GET, 'id_renta', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($idRenta === false || $idRenta === null) { responderListaPenalizaciones(400, ['correcto' => false, 'mensaje' => 'La renta indicada no es valida.']); }
try {
    $conexion = obtenerConexionPDO();
    $consulta = $conexion->prepare('SELECT id_penalizacion, id_detalle, tipo, descripcion, importe, fecha, estado FROM penalizaciones WHERE id_renta = :id_renta ORDER BY fecha DESC, id_penalizacion DESC');
    $consulta->execute(['id_renta' => $idRenta]);
    $penalizaciones = $consulta->fetchAll();
    responderListaPenalizaciones(200, ['correcto' => true, 'total' => count($penalizaciones), 'penalizaciones' => $penalizaciones]);
} catch (Throwable $error) { responderListaPenalizaciones(500, ['correcto' => false, 'mensaje' => 'No fue posible consultar las penalizaciones.']); }
