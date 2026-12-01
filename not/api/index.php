<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$base = __DIR__ . '/mrtt/mttt/auth/';

if (is_dir($base)) {
    chdir($base);
}

$cleanUri = preg_replace('#^/?auth/?#', '', ltrim($uri, '/'));

if ($cleanUri === '' || $cleanUri === 'auth') {
    require $base . 'signin.php';
    exit;
}

$paths = [
    $base . $cleanUri,
    $base . $cleanUri . '.php',
    $base . 'res/' . basename($cleanUri),
    $base . 'res/cdn/' . basename($cleanUri),
    $base . basename($cleanUri),
    $base . basename($cleanUri) . '.php'
];

foreach ($paths as $target) {
    if (file_exists($target) && is_file($target)) {
        $ext = strtolower(pathinfo($target, PATHINFO_EXTENSION));
        $mimes = [
            'css'   => 'text/css',
            'js'    => 'application/javascript',
            'png'   => 'image/png',
            'jpg'   => 'image/jpeg',
            'jpeg'  => 'image/jpeg',
            'gif'   => 'image/gif',
            'svg'   => 'image/svg+xml',
            'ico'   => 'image/x-icon',
            'woff'  => 'font/woff',
            'woff2' => 'font/woff2',
            'ttf'   => 'font/ttf'
        ];
        if (isset($mimes[$ext])) {
            header('Content-Type: ' . $mimes[$ext]);
            readfile($target);
            exit;
        }
        if ($ext === 'php') {
            require $target;
            exit;
        }
    }
}

die("File not found: " . htmlspecialchars($base . $cleanUri));
