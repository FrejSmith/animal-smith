<?php

declare(strict_types=1);

// Cookie de session sécurisé, à régler AVANT session_start()
// httponly : inaccessible au JavaScript (protège contre le vol par XSS)
// samesite Lax : le cookie n'est pas envoyé par un autre site (protège contre le CSRF)
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']), // true quand le site est en HTTPS
        'samesite' => 'Lax',
    ]);
    session_start();
}

function getDbConnection(): PDO
{
    $host = getenv('DB_HOST') ?: 'localhost';
    $port = getenv('DB_PORT') ?: '3306';
    $dbname = getenv('DB_NAME') ?: 'animal_smith';
    $user = getenv('DB_USER') ?: 'root';
    $password = getenv('DB_PASS') ?: '';

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        $host,
        $port,
        $dbname
    );

    return new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}

// CORS : seul le front Vue a le droit d'appeler l'API (plus de "*")
// FRONT_URL vient des variables d'environnement (voir .env.example)
function sendCorsHeaders(): void
{
    $allowedOrigin = getenv('FRONT_URL') ?: 'http://localhost:5173';
    header('Access-Control-Allow-Origin: ' . $allowedOrigin);
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    header('Access-Control-Allow-Credentials: true'); // cookie de session envoyé par le front Vue
    header('Vary: Origin');
}

// Le navigateur envoie d'abord une requête OPTIONS ("preflight") : on y répond sans rien faire
function handlePreflight(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
        sendCorsHeaders();
        http_response_code(204);
        exit;
    }
}

function respond(array $payload, int $status = 200): void
{
    header('Content-Type: application/json; charset=utf-8');
    sendCorsHeaders();
    http_response_code($status);
    echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}
