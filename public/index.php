<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\ExceptionHandler;
use App\Core\Router;

ExceptionHandler::register();

$router = new Router();
$router->dispatch($_GET['url'] ?? '');
