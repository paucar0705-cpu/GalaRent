<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/auth.php';

function responderLogin(int $codigoHttp, array $datos): void
{
    http_response_code($codigoHttp);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderLogin(405, [
        'correcto' => false,
        'mensaje' => 'Metodo no permitido.',
    ]);
}

$contenido = file_get_contents('php://input');
$datos = json_decode($contenido !== false ? $contenido : '', true);

if (!is_array($datos)) {
    responderLogin(400, [
        'correcto' => false,
        'mensaje' => 'La solicitud debe enviarse en formato JSON valido.',
    ]);
}

$usuarioOCorreo = trim((string) ($datos['usuario'] ?? ''));
$password = (string) ($datos['password'] ?? '');

if ($usuarioOCorreo === '' || $password === '') {
    responderLogin(400, [
        'correcto' => false,
        'mensaje' => 'Usuario o correo y contrasena son obligatorios.',
    ]);
}

try {
    $conexion = obtenerConexionPDO();

    $consulta = $conexion->prepare("
        SELECT
            u.id_usuario,
            u.nombres,
            u.apellidos,
            u.nombre_usuario,
            u.correo,
            u.password_hash,
            r.nombre AS rol
        FROM usuarios u
        INNER JOIN roles r ON r.id_rol = u.id_rol
        WHERE u.activo = 1
          AND r.activo = 1
          AND (u.nombre_usuario = :usuario_nombre OR u.correo = :usuario_correo)
        LIMIT 1
    ");
    $consulta->execute([
        'usuario_nombre' => $usuarioOCorreo,
        'usuario_correo' => $usuarioOCorreo,
    ]);
    $usuario = $consulta->fetch();

    $hashCompatible = $usuario && password_get_info((string) $usuario['password_hash'])['algo'] !== 0;
    $credencialesValidas = $hashCompatible
        && password_verify($password, (string) $usuario['password_hash']);

    if (!$credencialesValidas) {
        responderLogin(401, [
            'correcto' => false,
            'mensaje' => 'Usuario o contrasena invalidos.',
        ]);
    }

    iniciarSesionSegura();
    session_regenerate_id(true);

    $_SESSION['admin'] = [
        'id_usuario' => (int) $usuario['id_usuario'],
        'nombre_usuario' => $usuario['nombre_usuario'],
        'nombre' => trim($usuario['nombres'] . ' ' . $usuario['apellidos']),
        'rol' => $usuario['rol'],
    ];

    responderLogin(200, [
        'correcto' => true,
        'mensaje' => 'Inicio de sesion correcto.',
        'usuario' => $_SESSION['admin'],
    ]);
} catch (Throwable $error) {
    responderLogin(500, [
        'correcto' => false,
        'mensaje' => 'No fue posible iniciar sesion en este momento.',
    ]);
}
