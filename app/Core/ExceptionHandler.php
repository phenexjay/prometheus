<?php

namespace App\Core;

class ExceptionHandler
{
    public static function register(): void
    {
        set_exception_handler([self::class, 'handle']);
    }

    public static function handle(\Throwable $exception): void
    {
        http_response_code(500);

        Logger::error($exception);

        $config = require __DIR__ . '/../../config/config.php';

        if ($config['debug'] ?? false) {
            echo "<h1>Uncaught Exception</h1>";
            echo "<pre>" . $exception . "</pre>";
            return;
        }

        $controller = new Controller();
        $controller->render('errors/500', [
            'title' => 'Serverfehler'
        ]);
    }
}
