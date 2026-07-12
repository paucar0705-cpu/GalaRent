<?php

declare(strict_types=1);

function iniciarSesionSegura(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'use_strict_mode' => true,
    ]);
}

function haySesionAdministrativa(): bool
{
    iniciarSesionSegura();

    return isset($_SESSION['admin'])
        && is_array($_SESSION['admin'])
        && isset($_SESSION['admin']['id_usuario']);
}

function obtenerAdministradorSesion(): ?array
{
    return haySesionAdministrativa() ? $_SESSION['admin'] : null;
}

function exigirSesionAdministrativa(bool $respuestaJson = false): array
{
    if (haySesionAdministrativa()) {
        return $_SESSION['admin'];
    }

    if ($respuestaJson) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');

        echo json_encode([
            'correcto' => false,
            'mensaje' => 'Debes iniciar sesion para continuar.',
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    header('Location: login.php');
    exit;
}

function redirigirSiYaInicioSesion(string $destino = 'index.php'): void
{
    if (haySesionAdministrativa()) {
        header('Location: ' . $destino);
        exit;
    }
}
