<?php

namespace App\Core;

class Router
{
    public function dispatch(string $uri): void
    {
        $uri = trim($uri, '/');
        $segments = explode('/', $uri);

        $controllerName = !empty($segments[0])
            ? ucfirst($segments[0]) . 'Controller'
            : 'HomeController';

        $method = $segments[1] ?? 'index';

        $controllerClass = "App\\Controllers\\{$controllerName}";

        if (!class_exists($controllerClass)) {
            $this->error404();
            return;
        }

        $controller = new $controllerClass();

        if (!method_exists($controller, $method)) {
            $this->error404();
            return;
        }

        $controller->$method();
    }

    private function error404(): void
    {
        http_response_code(404);

        $controller = new Controller();
        $controller->render('errors/404', [
            'title' => '404 – Seite nicht gefunden'
        ]);
    }
}
