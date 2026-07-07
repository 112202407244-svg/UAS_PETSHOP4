<?php

defined('DB_HOST') || define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
defined('DB_PORT') || define('DB_PORT', getenv('DB_PORT') ?: '3306');
defined('DB_NAME') || define('DB_NAME', getenv('DB_NAME') ?: 'petshop');
defined('DB_USER') || define('DB_USER', getenv('DB_USER') ?: 'root');
defined('DB_PASS') || define('DB_PASS', getenv('DB_PASS') ?: '');
defined('DB_CHARSET') || define('DB_CHARSET', getenv('DB_CHARSET') ?: 'utf8mb4');

defined('RAJAONGKIR_BASE_URL') || define(
    'RAJAONGKIR_BASE_URL',
    rtrim(getenv('RAJAONGKIR_BASE_URL') ?: 'https://rajaongkir.komerce.id/api/v1', '/')
);
defined('RAJAONGKIR_KEY') || define('RAJAONGKIR_KEY', getenv('RAJAONGKIR_KEY') ?: '');
defined('RAJAONGKIR_ORIGIN') || define('RAJAONGKIR_ORIGIN', getenv('RAJAONGKIR_ORIGIN') ?: '');
