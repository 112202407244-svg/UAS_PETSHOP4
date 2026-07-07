<?php

class Controller
{
    protected function model(string $model): object
    {
        $file = BASE_PATH . '/app/models/' . $model . '.php';

        if (!file_exists($file)) {
            throw new RuntimeException('Model tidak ditemukan: ' . $model);
        }

        require_once $file;

        return new $model();
    }

    protected function view(string $view, array $data = []): void
    {
        $file = BASE_PATH . '/app/views/' . $view . '.php';

        if (!file_exists($file)) {
            throw new RuntimeException('View tidak ditemukan: ' . $view);
        }

        extract($data, EXTR_SKIP);
        require $file;
    }

    protected function redirect(string $path): void
    {
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            header('Location: ' . $path);
        } else {
            header('Location: ' . BASE_URL . ltrim($path, '/'));
        }

        exit;
    }

    protected function json(array $payload, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');

        echo json_encode($payload);
        exit;
    }

    protected function isPost(): bool
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }

    protected function input(string $key, mixed $default = ''): mixed
    {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }

    protected function flash(string $key, string $message): void
    {
        $_SESSION['_flash'][$key] = $message;
    }

    protected function consumeFlash(string $key): ?string
    {
        if (!isset($_SESSION['_flash'][$key])) {
            return null;
        }

        $message = $_SESSION['_flash'][$key];
        unset($_SESSION['_flash'][$key]);

        return $message;
    }
}
