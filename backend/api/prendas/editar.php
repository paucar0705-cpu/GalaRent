<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/auth.php';

function responderEditarPrenda(int $codigoHttp, array $datos): void
{
    http_response_code($codigoHttp);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

function normalizarUrlImagenPrenda(?string $valor): string
{
    $url = trim((string) $valor);

    if ($url === '') {
        return '';
    }

    if (filter_var($url, FILTER_VALIDATE_URL)) {
        $esHttp = str_starts_with(strtolower($url), 'http://') || str_starts_with(strtolower($url), 'https://');
        return $esHttp ? $url : '';
    }

    if (preg_match('/^[A-Za-z0-9._~\/%-]+\.(jpg|jpeg|png|webp|gif)(\?[A-Za-z0-9._~=&%-]+)?$/i', $url) === 1) {
        return $url;
    }

    return '';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderEditarPrenda(405, ['correcto' => false, 'mensaje' => 'Metodo no permitido.']);
}

exigirSesionAdministrativa(true);

$d = json_decode(file_get_contents('php://input') ?: '', true);

if (!is_array($d)) {
    responderEditarPrenda(400, ['correcto' => false, 'mensaje' => 'JSON invalido.']);
}

$id = filter_var($d['id_prenda'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$codigo = trim((string) ($d['codigo'] ?? ''));
$nombre = trim((string) ($d['nombre'] ?? ''));
$idCategoria = filter_var($d['id_categoria'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$idTalla = filter_var($d['id_talla'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$idColor = filter_var($d['id_color'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$idTipoEvento = filter_var($d['id_tipo_evento'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$precio = filter_var($d['precio_renta'] ?? null, FILTER_VALIDATE_FLOAT);
$estado = trim((string) ($d['estado'] ?? 'disponible'));
$fotoEntrada = trim((string) ($d['fotografia_principal'] ?? ''));
$fotoPrincipal = normalizarUrlImagenPrenda($fotoEntrada);

if (
    $id === false
    || $codigo === ''
    || $nombre === ''
    || $idCategoria === false
    || $precio === false
    || $precio < 0
    || !in_array($estado, ['disponible', 'reservada', 'rentada', 'limpieza', 'reparacion', 'no_disponible'], true)
) {
    responderEditarPrenda(400, ['correcto' => false, 'mensaje' => 'Los datos de la prenda no son validos.']);
}

if ($fotoEntrada !== '' && $fotoPrincipal === '') {
    responderEditarPrenda(400, ['correcto' => false, 'mensaje' => 'La URL de imagen principal no es valida.']);
}

$pdo = null;

try {
    $pdo = obtenerConexionPDO();
    $pdo->beginTransaction();

    if ($fotoPrincipal !== '') {
        $consultaFoto = $pdo->prepare('SELECT id_prenda FROM fotos_prendas WHERE ruta_archivo = :ruta AND id_prenda <> :id_prenda LIMIT 1');
        $consultaFoto->execute(['ruta' => $fotoPrincipal, 'id_prenda' => $id]);
        if ($consultaFoto->fetch()) {
            $pdo->rollBack();
            responderEditarPrenda(409, ['correcto' => false, 'mensaje' => 'La imagen indicada ya esta asociada a otra prenda.']);
        }
    }

    $q = $pdo->prepare('
        UPDATE prendas
        SET codigo = :codigo,
            nombre = :nombre,
            id_categoria = :id_categoria,
            id_talla = :id_talla,
            id_color = :id_color,
            id_tipo_evento = :id_tipo_evento,
            precio_renta = :precio,
            estado = :estado,
            updated_at = CURRENT_TIMESTAMP
        WHERE id_prenda = :id
    ');
    $q->execute([
        'codigo' => $codigo,
        'nombre' => $nombre,
        'id_categoria' => $idCategoria,
        'id_talla' => $idTalla ?: null,
        'id_color' => $idColor ?: null,
        'id_tipo_evento' => $idTipoEvento ?: null,
        'precio' => round((float) $precio, 2),
        'estado' => $estado,
        'id' => $id,
    ]);

    if ($fotoPrincipal !== '') {
        $desactivar = $pdo->prepare('
            UPDATE fotos_prendas
            SET activo = 0, es_principal = 0
            WHERE id_prenda = :id_prenda
              AND activo = 1
              AND es_principal = 1
              AND ruta_archivo <> :ruta
        ');
        $desactivar->execute(['id_prenda' => $id, 'ruta' => $fotoPrincipal]);

        $consultaActual = $pdo->prepare('SELECT id_foto FROM fotos_prendas WHERE id_prenda = :id_prenda AND ruta_archivo = :ruta LIMIT 1');
        $consultaActual->execute(['id_prenda' => $id, 'ruta' => $fotoPrincipal]);
        $fotoActual = $consultaActual->fetch();

        if ($fotoActual) {
            $actualizarFoto = $pdo->prepare('
                UPDATE fotos_prendas
                SET texto_alternativo = :texto, es_principal = 1, orden_visual = 1, activo = 1
                WHERE id_foto = :id_foto
            ');
            $actualizarFoto->execute(['texto' => $nombre, 'id_foto' => $fotoActual['id_foto']]);
        } else {
            $insertarFoto = $pdo->prepare('
                INSERT INTO fotos_prendas (id_prenda, ruta_archivo, texto_alternativo, es_principal, orden_visual, activo)
                VALUES (:id_prenda, :ruta, :texto, 1, 1, 1)
            ');
            $insertarFoto->execute(['id_prenda' => $id, 'ruta' => $fotoPrincipal, 'texto' => $nombre]);
        }
    }

    $pdo->commit();
    responderEditarPrenda(200, ['correcto' => true, 'mensaje' => 'Prenda actualizada.']);
} catch (Throwable $e) {
    if ($pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    responderEditarPrenda(500, ['correcto' => false, 'mensaje' => 'No fue posible actualizar la prenda.']);
}
