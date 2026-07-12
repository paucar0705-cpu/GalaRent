<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/auth.php';
function responderPrendas(int $codigoHttp, array $datos): void { http_response_code($codigoHttp); echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'GET') { responderPrendas(405, ['correcto' => false, 'mensaje' => 'Metodo no permitido.']); }
exigirSesionAdministrativa(true);
$busqueda = trim((string) ($_GET['buscar'] ?? ''));
try {
    $pdo = obtenerConexionPDO();
    $sql = 'SELECT p.id_prenda, p.codigo, p.nombre, p.id_categoria, p.id_talla, p.id_color, p.id_tipo_evento, p.precio_renta, p.estado, p.activo, cp.nombre categoria, t.nombre talla, co.nombre color, te.nombre tipo_evento, fp.ruta_archivo AS fotografia_principal, fp.texto_alternativo AS fotografia_texto_alternativo
        FROM prendas p
        INNER JOIN categorias_prendas cp ON cp.id_categoria = p.id_categoria
        LEFT JOIN tallas t ON t.id_talla = p.id_talla
        LEFT JOIN colores co ON co.id_color = p.id_color
        LEFT JOIN tipos_evento te ON te.id_tipo_evento = p.id_tipo_evento
        LEFT JOIN (
            SELECT f1.id_prenda, f1.ruta_archivo, f1.texto_alternativo
            FROM fotos_prendas f1
            INNER JOIN (
                SELECT id_prenda, MIN(id_foto) AS id_foto
                FROM fotos_prendas
                WHERE activo = 1 AND es_principal = 1
                GROUP BY id_prenda
            ) f2 ON f2.id_foto = f1.id_foto
        ) fp ON fp.id_prenda = p.id_prenda';
    $params = [];
    if ($busqueda !== '') { $sql .= ' WHERE p.nombre LIKE :buscar OR p.codigo LIKE :buscar'; $params['buscar'] = '%' . $busqueda . '%'; }
    $sql .= ' ORDER BY p.nombre ASC';
    $consulta = $pdo->prepare($sql);
    $consulta->execute($params);
    $catalogos = [
        'categorias' => $pdo->query('SELECT id_categoria, nombre FROM categorias_prendas WHERE activo = 1 ORDER BY nombre')->fetchAll(),
        'tallas' => $pdo->query('SELECT id_talla, nombre FROM tallas WHERE activo = 1 ORDER BY orden_visual, nombre')->fetchAll(),
        'colores' => $pdo->query('SELECT id_color, nombre FROM colores WHERE activo = 1 ORDER BY nombre')->fetchAll(),
        'tipos_evento' => $pdo->query('SELECT id_tipo_evento, nombre FROM tipos_evento WHERE activo = 1 ORDER BY nombre')->fetchAll(),
    ];
    $prendas = $consulta->fetchAll();
    responderPrendas(200, ['correcto' => true, 'total' => count($prendas), 'prendas' => $prendas, 'catalogos' => $catalogos]);
} catch (Throwable $error) { responderPrendas(500, ['correcto' => false, 'mensaje' => 'No fue posible consultar prendas.']); }
