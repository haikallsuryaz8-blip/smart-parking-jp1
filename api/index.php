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

require __DIR__ . '/../public/index.php';
