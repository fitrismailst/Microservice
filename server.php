<?php

$publicPath = getcwd();

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? ''
);

// Pada Windows, symlink public/storage mengarah ke luar folder public/ (yaitu storage/app/public),
// sehingga built-in server PHP (php -S) dapat menolak akses jika me-return false.
// Biarkan request /storage/* ditangani langsung oleh rute Laravel di public/index.php.
if ($uri !== '/' && ! str_starts_with($uri, '/storage/') && file_exists($publicPath.$uri)) {
    return false;
}

$formattedDateTime = date('D M j H:i:s Y');

$requestMethod = $_SERVER['REQUEST_METHOD'];
$remoteAddress = $_SERVER['REMOTE_ADDR'].':'.$_SERVER['REMOTE_PORT'];

file_put_contents('php://stdout', "[$formattedDateTime] $remoteAddress [$requestMethod] URI: $uri\n");

require_once $publicPath.'/index.php';
