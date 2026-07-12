<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/auth.php';
function responderResumen(int $codigoHttp, array $datos): void { http_response_code($codigoHttp); echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'GET') { responderResumen(405, ['correcto' => false, 'mensaje' => 'Metodo no permitido.']); }
exigirSesionAdministrativa(true);
try {
    $pdo = obtenerConexionPDO();
    $consultas = [
        'solicitudes_pendientes' => "SELECT COUNT(*) FROM reservaciones WHERE estado = 'pendiente'",
        'rentas_confirmadas' => "SELECT COUNT(*) FROM rentas WHERE estado = 'confirmada'",
        'rentas_entregadas' => "SELECT COUNT(*) FROM rentas WHERE estado = 'entregada'",
        'rentas_retrasadas' => "SELECT COUNT(*) FROM rentas WHERE estado = 'retrasada'",
        'prendas_disponibles' => "SELECT COUNT(*) FROM prendas WHERE estado = 'disponible' AND activo = 1",
        'prendas_rentadas' => "SELECT COUNT(*) FROM prendas WHERE estado = 'rentada' AND activo = 1",
        'prendas_limpieza' => "SELECT COUNT(*) FROM prendas WHERE estado = 'limpieza' AND activo = 1",
        'prendas_reparacion' => "SELECT COUNT(*) FROM prendas WHERE estado = 'reparacion' AND activo = 1",
    ];
    $resumen = [];
    foreach ($consultas as $clave => $sql) { $resumen[$clave] = (int) $pdo->query($sql)->fetchColumn(); }
    $sqlSaldos = 'SELECT COALESCE(SUM(r.total_renta + COALESCE(pen.total,0) - COALESCE(pag.total,0)),0)
        FROM rentas r
        LEFT JOIN (SELECT id_renta, SUM(importe) total FROM penalizaciones WHERE estado = "vigente" GROUP BY id_renta) pen ON pen.id_renta = r.id_renta
        LEFT JOIN (SELECT id_renta, SUM(importe) total FROM pagos WHERE estado = "vigente" AND tipo IN ("anticipo","abono","liquidacion") GROUP BY id_renta) pag ON pag.id_renta = r.id_renta
        WHERE r.estado IN ("pendiente","confirmada","entregada","retrasada")';
    $resumen['saldos_pendientes'] = round((float) $pdo->query($sqlSaldos)->fetchColumn(), 2);
    responderResumen(200, ['correcto' => true, 'resumen' => $resumen]);
} catch (Throwable $error) { responderResumen(500, ['correcto' => false, 'mensaje' => 'No fue posible consultar el resumen.']); }
