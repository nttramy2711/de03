<?php
// Hosting: config.local.php do GitHub Actions tao tu secrets. Docker: lay tu bien moi truong.
if (file_exists(__DIR__ . '/config.local.php')) {
    return require __DIR__ . '/config.local.php';
}
return [
    'host' => getenv('DB_HOST') ?: 'db',
    'user' => getenv('DB_USER') ?: 'root',
    'pass' => getenv('DB_PASS') ?: '123456',
    'name' => getenv('DB_NAME') ?: 'de03',
];
