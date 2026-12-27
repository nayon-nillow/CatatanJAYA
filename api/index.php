<?php

// Siapkan folder temporary yang bisa ditulis di Vercel (/tmp)
$storage = '/tmp/storage';
$dirs = [
    $storage . '/app',
    $storage . '/framework/cache/data',
    $storage . '/framework/sessions',
    $storage . '/framework/views',
    $storage . '/logs',
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

// Set semua path & driver penting ke $_ENV dan $_SERVER agar dibaca Laravel
$env = [
    'APP_STORAGE'          => $storage,
    'LARAVEL_STORAGE_PATH' => $storage,
    'VIEW_COMPILED_PATH'   => $storage . '/framework/views',
    'APP_PACKAGES_CACHE'   => '/tmp/packages.php',
    'APP_SERVICES_CACHE'   => '/tmp/services.php',
    'APP_CONFIG_CACHE'     => '/tmp/config.php',
    'APP_ROUTES_CACHE'     => '/tmp/routes-v7.php',
    'APP_EVENTS_CACHE'     => '/tmp/events.php',
    'LOG_CHANNEL'          => 'stderr',
    'SESSION_DRIVER'       => 'cookie',
    'CACHE_STORE'          => 'array',
    'QUEUE_CONNECTION'     => 'sync',
];

foreach ($env as $key => $value) {
    putenv("$key=$value");
    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;
}

require __DIR__ . '/../public/index.php';
