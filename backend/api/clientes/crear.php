<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/auth.php';

function responderCrearCliente(int $codigoHttp, array $datos): void
{
    http_response_code($codigoHttp);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderCrearCliente(405, [
        'correcto' => false,
        'mensaje' => 'Metodo no permitido.',
    ]);
}

exigirSesionAdministrativa(true);

$datos = json_decode(file_get_contents('php://input') ?: '', true);

if (!is_array($datos)) {
    responderCrearCliente(400, [
        'correcto' => false,
        'mensaje' => 'La solicitud debe enviarse en formato JSON valido.',
    ]);
}

$nombres = trim((string) ($datos['nombres'] ?? ''));
$apellidos = trim((string) ($datos['apellidos'] ?? ''));
$telefono = trim((string) ($datos['telefono'] ?? ''));
$correo = trim((string) ($datos['correo'] ?? ''));
$direccion = trim((string) ($datos['direccion'] ?? ''));
$notas = trim((string) ($datos['notas'] ?? ''));

if ($nombres === '' || $apellidos === '' || $telefono === '') {
    responderCrearCliente(400, [
        'correcto' => false,
        'mensaje' => 'Nombres, apellidos y telefono son obligatorios.',
    ]);
}

if ($correo !== '' && !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    responderCrearCliente(400, [
        'correcto' => false,
        'mensaje' => 'El correo no tiene un formato valido.',
    ]);
}

try {
    $pdo = obtenerConexionPDO();

    $sqlDuplicado = 'SELECT id_cliente FROM clientes WHERE telefono = :telefono';
    $parametrosDuplicado = ['telefono' => $telefono];

    if ($correo !== '') {
        $sqlDuplicado .= ' OR correo = :correo';
        $parametrosDuplicado['correo'] = $correo;
    }

    $sqlDuplicado .= ' LIMIT 1';
    $consultaDuplicado = $pdo->prepare($sqlDuplicado);
    $consultaDuplicado->execute($parametrosDuplicado);

    if ($consultaDuplicado->fetch()) {
        responderCrearCliente(409, [
            'correcto' => false,
            'mensaje' => 'Ya existe un cliente con ese telefono o correo.',
        ]);
    }

    $insertar = $pdo->prepare('
        INSERT INTO clientes (nombres, apellidos, telefono, correo, direccion, notas, activo)
        VALUES (:nombres, :apellidos, :telefono, :correo, :direccion, :notas, 1)
    ');
    $insertar->execute([
        'nombres' => $nombres,
        'apellidos' => $apellidos,
        'telefono' => $telefono,
        'correo' => $correo !== '' ? $correo : null,
        'direccion' => $direccion !== '' ? $direccion : null,
        'notas' => $notas !== '' ? $notas : null,
    ]);

    responderCrearCliente(200, [
        'correcto' => true,
        'mensaje' => 'Cliente registrado correctamente.',
        'id_cliente' => (int) $pdo->lastInsertId(),
    ]);
} catch (Throwable $error) {
    responderCrearCliente(500, [
        'correcto' => false,
        'mensaje' => 'No fue posible registrar el cliente.',
    ]);
}
