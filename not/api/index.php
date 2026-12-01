<?php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$base = __DIR__ . '/mrtt/mttt/auth/';

if ($uri === '/' || $uri === '' || $uri === '/auth' || $uri === '/auth/') {
    require $base . 'signin.php';
    exit;
}

$file = basename($uri);
if (file_exists($base . $file)) {
    $ext = pathinfo($file, PATHINFO_EXTENSION);
    $mimes = [
        'css' => 'text/css',
        'js'  => 'application/javascript',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg'=> 'image/jpeg',
        'gif' => 'image/gif',
        'svg' => 'image/svg+xml'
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
