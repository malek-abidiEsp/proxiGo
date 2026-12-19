<?php
namespace App\Core;

abstract class Controller
{
    /** Génère une URL : url('back','produit','edit',['id'=>3]) */
    public static function url(string $area, string $c, string $a = 'index', array $p = []): string
    {
        return 'index.php?' . http_build_query(array_merge(['area' => $area, 'c' => $c, 'a' => $a], $p));
    }

    protected function render(string $view, array $data = [], string $layout = 'front'): void
    {
        extract($data);
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        ob_start();
        require __DIR__ . "/../Views/$view.php";
        $content = ob_get_clean();
        require __DIR__ . "/../Views/layouts/$layout.php";
    }

    protected function redirect(string $url): void
    {
        header("Location: $url");
        exit;
    }

    protected function flash(string $type, string $msg): void
    {
        $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
    }

    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    /** Protection CSRF */
    public static function csrfToken(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    protected function checkCsrf(): void
    {
        $t = $_POST['csrf'] ?? '';
        if (!is_string($t) || !hash_equals($_SESSION['csrf'] ?? '', $t)) {
            http_response_code(419);
            exit('Session expirée ou requête invalide (CSRF).');
        }
    }

    /** Back Office réservé aux admins (role_id = 1) */
    protected function requireAdmin(): void
    {
        $u = $_SESSION['user'] ?? null;
        if (!$u || (int)$u['role_id'] !== 1) {
            $this->flash('error', 'Accès réservé aux administrateurs.');
            $this->redirect(self::url('front', 'auth', 'login'));
        }
    }
}
