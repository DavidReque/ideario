<?php

// helpers globales para manejar base path y urls

if (!function_exists('base_path')) {
    function base_path(): string
    {
        $base = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        $base = rtrim($base, '/');
        if ($base === '' || $base === '/') {
            return '';
        }
        return $base;
    }
}

if (!function_exists('url')) {
    function url(string $path): string
    {
        $base = base_path();
        $normalized = '/' . ltrim($path, '/');
        return $base . $normalized;
    }
}

if (!function_exists('redirect')) {
    function redirect(string $path): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        header('Location: ' . url($path));
        exit;
    }
}

if (!function_exists('no_cache')) {
    function no_cache(): void
    {
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('Expires: 0');
    }
}

if (!function_exists('json_response')) {
    // devuelve una respuesta json para peticiones ajax
    // $success: true o false
    // $message: mensaje de la respuesta
    // $data: datos a devolver
    // $statusCode: codigo de estado HTTP
    // ejemplo: json_response(true, 'Usuario creado correctamente', ['user' => $user], 201);
    function json_response(bool $success, string $message = '', array $data = [], int $statusCode = 200): void
    {
        header('Content-Type: application/json');
        http_response_code($statusCode);
        echo json_encode([
            'success' => $success,
            'message' => $message,
            'data' => $data
        ]);
        exit;
    }
}


