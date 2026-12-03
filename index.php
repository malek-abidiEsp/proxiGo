<?php

$controllerName = $_GET['controller'] ?? 'front';
$action         = $_GET['action'] ?? 'index';

$controllers = [
    'front'    => 'FrontController',
    'produit'  => 'ProduitController',
    'boutique' => 'BoutiqueController',
];

if (!isset($controllers[$controllerName])) {
    die('Controller introuvable');
}

$class = $controllers[$controllerName];
require_once __DIR__ . '/controllers/' . $class . '.php';

$controller = new $class();

if (!method_exists($controller, $action)) {
    die('Action introuvable');
}

$controller->$action();