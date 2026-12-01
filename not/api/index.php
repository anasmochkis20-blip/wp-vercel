<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$base = __DIR__ . '/mrtt/mttt/auth/';

if (is_dir($base)) {
    chdir($base);
}

if ($uri === '/' || $uri === '' || $uri === '/auth' || $uri === '/auth/') {
    require $base . 'signin.php';
    exit;
}

$file = basename($uri);
if (file_exists($base . $file)) {
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $mimes = [
        'css'  => 'text/css',
        'js'   => 'application/javascript',
        'png'  => 'image/png',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif'  => 'image/gif',
        'svg'  => 'image/svg+xml',
        'ico'  => 'image/x-icon',
        'woff' => 'font/woff',
        'woff2'=> 'font/woff2',
        'ttf'  => 'font/ttf'
    ];
    if (isset($mimes[$ext])) {
        header('Content-Type: ' . $mimes[$ext]);
        readfile($base . $file);
        exit;
    }
    if ($ext === 'php') {
        require $base . $file;
        exit;
    }
}

require $base . 'signin.php';
