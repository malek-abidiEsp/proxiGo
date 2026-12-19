<?php
declare(strict_types=1);
session_start();

// Autoload : App\Controllers\Back\X  ->  app/Controllers/Back/X.php
spl_autoload_register(function (string $class): void {
    if (strpos($class, 'App\\') !== 0) return;
    $file = __DIR__ . '/app/' . str_replace('\\', '/', substr($class, 4)) . '.php';
    if (is_file($file)) require $file;
});

require __DIR__ . '/app/Core/helpers.php';

use App\Core\Router;

// Front controller : ?area=front|back&c=controller&a=action
(new Router())->dispatch();
