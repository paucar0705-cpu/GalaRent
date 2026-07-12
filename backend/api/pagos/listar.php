<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/auth.php';

function responderPagos(int $codigoHttp, array $datos): void
{
    http_response_code($codigoHttp);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    responderPagos(405, ['correcto' => false, 'mensaje' => 'Metodo no permitido.']);
}
exigirSesionAdministrativa(true);
$idRenta = filter_input(INPUT_GET, 'id_renta', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($idRenta === false || $idRenta === null) {
    responderPagos(400, ['correcto' => false, 'mensaje' => 'La renta indicada no es valida.']);
}

try {
    $conexion = obtenerConexionPDO();
    $consulta = $conexion->prepare('
        SELECT p.id_pago, p.fecha_pago, p.tipo, p.importe, p.referencia, p.estado, p.observaciones, mp.nombre AS metodo_pago
        FROM pagos p
        INNER JOIN metodos_pago mp ON mp.id_metodo_pago = p.id_metodo_pago
        WHERE p.id_renta = :id_renta
        ORDER BY p.fecha_pago DESC, p.id_pago DESC
    ');
    $consulta->execute(['id_renta' => $idRenta]);
    $pagos = $consulta->fetchAll();
    responderPagos(200, ['correcto' => true, 'total' => count($pagos), 'pagos' => $pagos]);
} catch (Throwable $error) {
    responderPagos(500, ['correcto' => false, 'mensaje' => 'No fue posible consultar los pagos.']);
}
