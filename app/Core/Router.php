<?php
namespace App\Core;

use ReflectionMethod;

class Router
{
    public function dispatch(): void
    {
        $area = ($_GET['area'] ?? 'front') === 'back' ? 'Back' : 'Front';
        $c    = preg_replace('/[^a-z]/', '', strtolower((string)($_GET['c'] ?? ($area === 'Back' ? 'commercant' : 'boutique'))));
        $a    = preg_replace('/[^a-zA-Z]/', '', (string)($_GET['a'] ?? 'index'));

        $class = $c === 'auth'
            ? 'App\\Controllers\\AuthController'
            : "App\\Controllers\\$area\\" . ucfirst($c) . 'Controller';

        if ($a === '' || !class_exists($class) || !$this->isAction($class, $a)) {
            http_response_code(404);
            exit('Page introuvable.');
        }
        (new $class())->$a();
    }

    /** Une action = méthode publique, non statique, définie dans le contrôleur lui-même */
    private function isAction(string $class, string $method): bool
    {
        if (!method_exists($class, $method) || $method[0] === '_') return false;
        $m = new ReflectionMethod($class, $method);
        return $m->isPublic() && !$m->isStatic() && $m->getDeclaringClass()->getName() === $class;
    }
}
