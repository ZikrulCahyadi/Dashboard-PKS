<?php

// Pastikan folder storage di /tmp (serverless writable) sudah terbuat
$storageDir = '/tmp/storage';

if (!is_dir($storageDir . '/framework/views')) {
    $subDirs = [
        $storageDir . '/app/public',
        $storageDir . '/framework/cache/data',
        $storageDir . '/framework/sessions',
        $storageDir . '/framework/views',
        $storageDir . '/logs',
    ];

    foreach ($subDirs as $dir) {
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
    }
}

// Set environment variable untuk runtime serverless
putenv("APP_STORAGE={$storageDir}");
$_ENV['APP_STORAGE'] = $storageDir;
$_SERVER['APP_STORAGE'] = $storageDir;

putenv("VIEW_COMPILED_PATH={$storageDir}/framework/views");
$_ENV['VIEW_COMPILED_PATH'] = "{$storageDir}/framework/views";
$_SERVER['VIEW_COMPILED_PATH'] = "{$storageDir}/framework/views";

// Normalisasi URI untuk Laravel router
if (isset($_SERVER['REQUEST_URI']) && str_starts_with($_SERVER['REQUEST_URI'], '/api/index.php')) {
    $_SERVER['REQUEST_URI'] = substr($_SERVER['REQUEST_URI'], strlen('/api/index.php')) ?: '/';
}
$_SERVER['SCRIPT_NAME'] = '/index.php';

// Jalankan Laravel
require __DIR__ . '/../public/index.php';
