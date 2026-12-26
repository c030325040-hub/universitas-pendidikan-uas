<?php

// Pastikan folder cache/view/log yang bisa ditulis di serverless (jika belum di-override di config)
$storageTmp = '/tmp/storage';
foreach (['framework/views', 'framework/cache', 'framework/sessions', 'logs'] as $dir) {
    $path = $storageTmp . '/' . $dir;
    if (!is_dir($path)) {
        @mkdir($path, 0777, true);
    }
}

$_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/../public/index.php';
$_SERVER['SCRIPT_NAME'] = '/index.php';

require __DIR__ . '/../public/index.php';
