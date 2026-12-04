<?php

/**
 * Vercel Serverless Entry Point for Laravel 12 (SIMLAB).
 * Menyiapkan direktori writable di /tmp, konfigurasi runtime serverless, dan fallback SQLite jika DB eksternal belum dikonfigurasi.
 */
$setEnv = static function (string $key, string $value): void {
    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;
    @putenv("{$key}={$value}");
};

$getEnv = static function (string $key, string $default = ''): string {
    $val = getenv($key);
    if ($val !== false && $val !== '') {
        return (string) $val;
    }
    if (!empty($_ENV[$key])) {
        return (string) $_ENV[$key];
    }
    if (!empty($_SERVER[$key])) {
        return (string) $_SERVER[$key];
    }
    return $default;
};

$setEnvIfEmpty = static function (string $key, string $value) use ($getEnv, $setEnv): void {
    if ($getEnv($key) === '') {
        $setEnv($key, $value);
    }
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
$setEnvIfEmpty('APP_NAME', 'SIMLAB UNY');
$setEnvIfEmpty('APP_ENV', 'production');
$setEnvIfEmpty('APP_DEBUG', 'false');
$setEnvIfEmpty('APP_KEY', 'base64:BVOsXsInFaRwPNV2IIHxth62TyaosHy+Mh5I0IwOtKg=');
$setEnvIfEmpty('APP_TIMEZONE', 'Asia/Jakarta');
$setEnvIfEmpty('APP_LOCALE', 'id');
$setEnvIfEmpty('APP_FALLBACK_LOCALE', 'id');
$setEnvIfEmpty('APP_CONFIG_CACHE', '/tmp/bootstrap-cache/config.php');
$setEnvIfEmpty('APP_EVENTS_CACHE', '/tmp/bootstrap-cache/events.php');
$setEnvIfEmpty('APP_PACKAGES_CACHE', '/tmp/bootstrap-cache/packages.php');
$setEnvIfEmpty('APP_ROUTES_CACHE', '/tmp/bootstrap-cache/routes.php');
$setEnvIfEmpty('APP_SERVICES_CACHE', '/tmp/bootstrap-cache/services.php');
$setEnv('VIEW_COMPILED_PATH', '/tmp/storage/framework/views');
$setEnvIfEmpty('CACHE_STORE', 'array');
$setEnvIfEmpty('CACHE_DRIVER', 'array');
$setEnvIfEmpty('QUEUE_CONNECTION', 'sync');
$setEnvIfEmpty('LOG_CHANNEL', 'stderr');
$setEnvIfEmpty('SESSION_SAME_SITE', 'lax');

$host = $_SERVER['HTTP_X_FORWARDED_HOST']
    ?? $_SERVER['HTTP_HOST']
    ?? $getEnv('VERCEL_PROJECT_PRODUCTION_URL')
    ?? $getEnv('VERCEL_URL');
if ($host !== '') {
    $currentAppUrl = $getEnv('APP_URL');
    if ($currentAppUrl === '' || str_contains($currentAppUrl, 'localhost')) {
        $cleanHost = preg_replace('#^https?://#i', '', $host);
        $setEnv('APP_URL', 'https://' . $cleanHost);
    }
}

$isHttps = (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
    || (($_SERVER['HTTPS'] ?? '') === 'on')
    || $host !== '';
if ($isHttps) {
    $setEnvIfEmpty('SESSION_SECURE_COOKIE', 'true');
}

$dbUrl = $getEnv('DB_URL');
$dbHost = $getEnv('DB_HOST');
$dbConnection = $getEnv('DB_CONNECTION');

$hasExternalDb = ($dbUrl !== '') || ($dbHost !== '' && $dbHost !== '127.0.0.1' && $dbHost !== 'localhost');

if (!$hasExternalDb && ($dbConnection === '' || $dbConnection === 'mysql' || $dbConnection === 'sqlite')) {
    $setEnv('DB_CONNECTION', 'sqlite');
    $setEnv('DB_DATABASE', '/tmp/database.sqlite');
    // Gunakan cookie session pada mode SQLite ephemeral agar tidak 419 Page Expired lintas container serverless
    $setEnv('SESSION_DRIVER', 'cookie');
    $setEnvIfEmpty('BCRYPT_ROUNDS', '10');
} else {
    $setEnvIfEmpty('SESSION_DRIVER', 'database');
}

require __DIR__ . '/../public/index.php';
