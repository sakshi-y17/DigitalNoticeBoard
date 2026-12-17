<?php
/*
 * Copy this file to config.local.php, then set a unique administrator password hash.
 * Generate one with: php -r "echo password_hash('choose-a-strong-password', PASSWORD_DEFAULT), PHP_EOL;"
 */
return [
    'database' => [
        'host' => 'localhost',
        'username' => 'root',
        'password' => '',
        'name' => 'digital_notice_board',
        'port' => 3306,
    ],
    'admin' => [
        'username' => 'notice_admin',
        'password_hash' => 'PASTE_A_PASSWORD_HASH_HERE',
    ],
];
