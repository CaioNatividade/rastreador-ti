<?php

// Somente servidor de testes local; não enviar ao InfinityFree.
declare(strict_types=1);

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (is_string($path) && preg_match('#^/(css|js)/[a-zA-Z0-9._/-]+$#', $path)) {
    $publicDir = realpath(dirname(__DIR__) . '/public');
    $file = realpath(dirname(__DIR__) . '/public' . $path);
    if ($publicDir !== false && $file !== false && is_file($file)
        && str_starts_with($file, $publicDir . DIRECTORY_SEPARATOR)) {
        header('Content-Type: ' . (str_ends_with($file, '.css') ? 'text/css' : 'application/javascript'));
        readfile($file);
        return;
    }
}

$_SERVER['SCRIPT_NAME'] = '/index.php';
$_GET['rota'] = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
require dirname(__DIR__) . '/index.php';
