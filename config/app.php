<?php

if (!defined('APP_NAME')) {
    define('APP_NAME', 'Pet Shop');
}

if (!defined('BASE_URL')) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? null) == 443);
    $scheme = $isHttps ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $scriptDirectory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/public/index.php'));
    $scriptDirectory = rtrim($scriptDirectory, '/');

    define('BASE_URL', $scheme . '://' . $host . ($scriptDirectory === '' ? '/' : $scriptDirectory . '/'));
}
