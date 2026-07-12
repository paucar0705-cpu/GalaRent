<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../middleware/auth.php';

function responderLogout(int $codigoHttp, array $datos): void
{
    http_response_code($codigoHttp);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderLogout(405, [
        'correcto' => false,
        'mensaje' => 'Metodo no permitido.',
    ]);
}

iniciarSesionSegura();
$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_destroy();

responderLogout(200, [
    'correcto' => true,
    'mensaje' => 'Sesion cerrada correctamente.',
]);
