<?php

$rawUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = ltrim($rawUri, '/');
$publicFile = __DIR__ . '/../public/' . $uri;

// Serve static assets (logo, css, js, etc.) directly
if ($uri !== '' && file_exists($publicFile) && !is_dir($publicFile)) {
    $ext = strtolower(pathinfo($publicFile, PATHINFO_EXTENSION));
    $mimeTypes = [
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif' => 'image/gif',
        'svg' => 'image/svg+xml',
        'webp' => 'image/webp',
        'css' => 'text/css',
        'js' => 'application/javascript',
        'ico' => 'image/x-icon',
    ];
    if (isset($mimeTypes[$ext])) {
        header('Content-Type: ' . $mimeTypes[$ext]);
        header('Cache-Control: public, max-age=86400');
        readfile($publicFile);
        exit;
    }
}

// Ensure writable /tmp directories for Laravel on Vercel
foreach (['/tmp/views', '/tmp/storage/framework/views', '/tmp/storage/framework/cache', '/tmp/storage/logs'] as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

// Copy seeded SQLite database to writable /tmp on cold start
$tmpDb = '/tmp/database.sqlite';
$srcDb = __DIR__ . '/../database/database.sqlite';
if (!file_exists($tmpDb) && file_exists($srcDb)) {
    copy($srcDb, $tmpDb);
}

// Forward DATABASE_URL into individual DB_* env vars for Laravel pgsql
$dbUrl = trim(getenv('DATABASE_URL') ?: ($_SERVER['DATABASE_URL'] ?? ($_ENV['DATABASE_URL'] ?? '')), " \t\n\r\0\x0B\"'_");
if ($dbUrl) {
    $dbUrl = str_replace('sslmode=require_', 'sslmode=require', $dbUrl);
    putenv("DATABASE_URL=$dbUrl");
    $_ENV['DATABASE_URL'] = $dbUrl;
    $_SERVER['DATABASE_URL'] = $dbUrl;
    $parts = parse_url($dbUrl);
    if ($parts && isset($parts['host'])) {
        $map = [
            'DB_CONNECTION' => 'pgsql',
            'DB_HOST' => $parts['host'],
            'DB_PORT' => (string) ($parts['port'] ?? 5432),
            'DB_DATABASE' => ltrim($parts['path'] ?? '', '/'),
            'DB_USERNAME' => $parts['user'] ?? '',
            'DB_PASSWORD' => $parts['pass'] ?? '',
            'DB_SSLMODE' => 'require',
        ];
        foreach ($map as $k => $v) {
            putenv("$k=$v");
            $_ENV[$k] = $v;
            $_SERVER[$k] = $v;
        }
    }
}

require __DIR__ . '/../public/index.php';
