<?php
declare(strict_types=1);

/** Shared application setup and small security helpers. */
ini_set('session.use_strict_mode', '1');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
    ]);
}

require_once __DIR__ . '/config.php';

function db_connection(): mysqli
{
    global $servername, $username, $password, $dbname, $port;

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $connection = new mysqli($servername, $username, $password, $dbname, $port);
    $connection->set_charset('utf8mb4');

    return $connection;
}

function is_admin_configured(): bool
{
    return ADMIN_USERNAME !== '' && ADMIN_PASSWORD_HASH !== '';
}

function require_admin(): void
{
    if (empty($_SESSION['loggedin'])) {
        header('Location: admin_login.php');
        exit;
    }
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf_token(string $token): bool
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function allowed_category(string $category): string
{
    $categories = ['General', 'Exams', 'Events', 'Holidays'];
    return in_array($category, $categories, true) ? $category : 'General';
}
