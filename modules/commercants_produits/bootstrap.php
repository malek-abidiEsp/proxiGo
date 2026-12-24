<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) session_start();

// Mode intégré : appelé depuis le index.php du projet commun (?module=commercants)
define('PG_INTEGRATED', defined('PG_FROM_ROOT'));
define('PG_BASE', PG_INTEGRATED ? 'index.php?module=commercants&' : 'index.php?');
// Module placé dans <repo>/modules/commercants_produits : on réutilise le login du projet commun
define('PG_IN_REPO', basename(dirname(__DIR__)) === 'modules' && is_file(dirname(__DIR__, 2) . '/index.php'));
// Racine du projet commun (<repo>/modules/commercants_produits/../..)
define('PG_ROOT', dirname(__DIR__, 2));
define('PG_ASSETS', PG_INTEGRATED ? 'modules/commercants_produits/assets/' : 'assets/');

// Autoload : App\Controllers\Back\X  ->  app/Controllers/Back/X.php
spl_autoload_register(function (string $class): void {
    if (strpos($class, 'App\\') !== 0) return;
    $file = __DIR__ . '/app/' . str_replace('\\', '/', substr($class, 4)) . '.php';
    if (is_file($file)) require $file;
});

require __DIR__ . '/app/Core/helpers.php';

// Routage : ?area=front|back&c=controller&a=action
(new \App\Core\Router())->dispatch();
