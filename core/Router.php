<?php

class Router
{
    public function dispatch(): void
    {
        $url = trim($_GET['url'] ?? 'cart', '/');
        $segments = $url === '' ? [] : explode('/', $url);

        $controllerName = !empty($segments[0]) ? ucfirst($segments[0]) . 'Controller' : 'CartController';
        $method = $segments[1] ?? 'index';
        $params = array_map('urldecode', array_slice($segments, 2));

        $controllerFile = BASE_PATH . '/app/controllers/' . $controllerName . '.php';

        if (!file_exists($controllerFile)) {
            http_response_code(404);
            echo 'Controller tidak ditemukan.';
            return;
        }

        require_once $controllerFile;

        if (!class_exists($controllerName)) {
            http_response_code(500);
            echo 'Class controller tidak valid.';
            return;
        }

        $controller = new $controllerName();

        if (!method_exists($controller, $method)) {
            http_response_code(404);
            echo 'Method tidak ditemukan.';
            return;
        }

        call_user_func_array([$controller, $method], $params);
    }
}
