<?php
declare(strict_types=1);

/*
 * Safe defaults for local development. Secrets belong in config.local.php, which
 * is ignored by Git. Copy config.example.php to get started.
 */
$settings = [
    'database' => [
        'host' => getenv('DB_HOST') ?: 'localhost',
        'username' => getenv('DB_USERNAME') ?: 'root',
        'password' => getenv('DB_PASSWORD') ?: '',
        'name' => getenv('DB_NAME') ?: 'digital_notice_board',
        'port' => (int) (getenv('DB_PORT') ?: 3306),
    ],
    'admin' => [
        'username' => getenv('ADMIN_USERNAME') ?: '',
        'password_hash' => getenv('ADMIN_PASSWORD_HASH') ?: '',
    ],
];

$localConfig = __DIR__ . '/config.local.php';
if (is_file($localConfig)) {
    $localSettings = require $localConfig;
    if (is_array($localSettings)) {
        $settings = array_replace_recursive($settings, $localSettings);
    }
}

$servername = (string) $settings['database']['host'];
$username = (string) $settings['database']['username'];
$password = (string) $settings['database']['password'];
$dbname = (string) $settings['database']['name'];
$port = (int) $settings['database']['port'];

define('ADMIN_USERNAME', (string) $settings['admin']['username']);
define('ADMIN_PASSWORD_HASH', (string) $settings['admin']['password_hash']);
