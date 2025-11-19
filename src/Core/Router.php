<?php

namespace App\Core;

// permite registrar rutas GET y POST
class Router
{
    private $routes = [];

    // registra una ruta tipo GET
    // $path: la ruta a registrar
    // $handler: el controlador y el metodo a ejecutar
    // ejemplo: $router->get('/login', [AuthController::class, 'loginForm']);
    public function get($path, $handler)
    {
        $this->routes['GET'][$path] = $handler;
    }

    // registra una ruta tipo POST
    public function post($path, $handler)
    {
        $this->routes['POST'][$path] = $handler;
    }

    // ejecuta la ruta correspondiente segn el metodo y la url
    public function dispatch()
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); // obtiene la url completa

        // normaliza quitando el base path (ej: /ideario/public)
        $base = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        $base = rtrim($base, '/');
        if ($base && $base !== '/') {
            if (strpos($uri, $base) === 0) {
                $uri = substr($uri, strlen($base));
                if ($uri === '') {
                    $uri = '/';
                }
            }
        }
        $method = $_SERVER['REQUEST_METHOD']; // Get o Post

        $handler = $this->routes[$method][$uri] ?? null;

        // si no existe la ruta, mostrar 404
        if (!$handler) {
            http_response_code(404);
            echo "404 Not Found";
            exit;
        }

        // si el handler es un array [Clase, Metodo], instanciar y llamar al metodo
        if (is_array($handler)) {
            [$class, $method] = $handler;
            $controller = new $class;
            $controller->$method();
        } else {
            // si es una función anonima, simplemente llamarla
            call_user_func($handler);
        }
    }
}
