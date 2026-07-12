<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../config/database.php';

try {
    $conexion = obtenerConexionPDO();
    $consulta = $conexion->query('SELECT DATABASE() AS base_datos');
    $resultado = $consulta->fetch();

    echo json_encode([
        'correcto' => true,
        'mensaje' => 'Conexión exitosa con GalaRent.',
        'base_datos' => $resultado['base_datos'] ?? 'galarent',
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
} catch (Throwable $error) {
    http_response_code(500);

    echo json_encode([
        'correcto' => false,
        'mensaje' => 'No fue posible conectar con la base de datos en este momento.',
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
