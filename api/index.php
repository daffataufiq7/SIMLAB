<?php

/**
 * Vercel Serverless Entry Point for Laravel 12 (SIMLAB).
 * Menyiapkan direktori writable di /tmp dan fallback database SQLite jika DB eksternal belum dikonfigurasi.
 */
$setEnv = static function (string $key, string $value): void {
    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;
    @putenv("{$key}={$value}");
};

foreach ([
    '/tmp/bootstrap-cache',
    '/tmp/storage/app/private/dokumen_oas',
    '/tmp/storage/app/public',
    '/tmp/storage/fonts',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/framework/testing',
    '/tmp/storage/framework/views',
    '/tmp/storage/logs',
] as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

$setEnv('VERCEL', '1');
$setEnv('VIEW_COMPILED_PATH', '/tmp/storage/framework/views');

$dbUrl = getenv('DB_URL') ?: ($_ENV['DB_URL'] ?? ($_SERVER['DB_URL'] ?? ''));
$dbHost = getenv('DB_HOST') ?: ($_ENV['DB_HOST'] ?? ($_SERVER['DB_HOST'] ?? ''));
$dbConnection = getenv('DB_CONNECTION') ?: ($_ENV['DB_CONNECTION'] ?? ($_SERVER['DB_CONNECTION'] ?? ''));

$hasExternalDb = ($dbUrl !== '') || ($dbHost !== '' && $dbHost !== '127.0.0.1' && $dbHost !== 'localhost');

if (!$hasExternalDb && ($dbConnection === '' || $dbConnection === 'mysql' || $dbConnection === 'sqlite')) {
    $setEnv('DB_CONNECTION', 'sqlite');
    $setEnv('DB_DATABASE', '/tmp/database.sqlite');
    if (!(getenv('BCRYPT_ROUNDS') ?: ($_ENV['BCRYPT_ROUNDS'] ?? ''))) {
        $setEnv('BCRYPT_ROUNDS', '10');
    }
}

require __DIR__ . '/../public/index.php';
