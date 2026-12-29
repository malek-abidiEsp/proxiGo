<?php
namespace App\Core;

abstract class Controller
{
    /** Génère une URL : url('back','produit','edit',['id'=>3]) */
    public static function url(string $area, string $c, string $a = 'index', array $p = []): string
    {
        return PG_BASE . http_build_query(array_merge(['area' => $area, 'c' => $c, 'a' => $a], $p));
    }

    protected function render(string $view, array $data = [], string $layout = 'front'): void
    {
        extract($data);
        $flash = $_SESSION['pg_flash'] ?? null;
        unset($_SESSION['pg_flash']);
        ob_start();
        require __DIR__ . "/../Views/$view.php";
        $content = ob_get_clean();

        if ($layout === 'back' && PG_INTEGRATED && is_file(PG_ROOT . '/views/layout_admin.php')) {
            $this->renderInGroupLayout($content, $flash, $data);
            return;
        }

        if ($layout === 'front' && PG_INTEGRATED && ($_SESSION['role'] ?? '') === 'user' && !empty($_SESSION['user_id']) && is_file(PG_ROOT . '/views/layout_user.php')) {
            require_once PG_ROOT . '/controllers/AuthController.php';
            $authController = new \AuthController();
            $user = $authController->findById((int) $_SESSION['user_id']);

            if (!$user || $user->isBanned()) {
                header('Location: index.php?action=login');
                exit;
            }

            $isMyShop = strpos($view, 'front/maboutique/') === 0;
            $title = $data['title'] ?? ($isMyShop ? 'My shop' : 'Shop');
            $activePage = $isMyShop ? 'my_shop' : 'shop';
            $flashHtml = $flash ? '<div class="pg-alert ' . e($flash['type']) . '">' . e($flash['msg']) . '</div>' : '';

            $content = '<link rel="stylesheet" href="' . e(asset('CSS/commerce.css')) . '">'
                . '<div class="pg">' . $flashHtml . $content . '</div>'
                . '<script src="' . e(asset('js/validation.js')) . '"></script>';

            require PG_ROOT . '/views/layout_user.php';
            return;
        }

        require __DIR__ . "/../Views/layouts/$layout.php";
    }
    /**
     * Back Office intégré : la page est affichée dans views/layout_admin.php du projet commun,
     * donc la sidebar du groupe (Dashboard, Users, Events...) reste visible.
     */
    private function renderInGroupLayout(string $body, ?array $flash, array $data): void
    {
        $active = $data['active'] ?? '';
        $tabs = '';
foreach ([
    ['dashboard', 'dashboard', 'Dashboard'],
    ['shop', 'shop', 'Shop'],
    ['commercants', 'commercant', 'My Shop'],
    ['produits', 'produit', 'Products'],
    ['categories', 'categorie', 'Categories']
] as [$k, $c, $label]) {
            $tabs .= '<a class="pg-btn sm' . ($active === $k ? '' : ' outline') . '" href="' . e(self::url('back', $c)) . '">' . $label . '</a> ';
        }
        $tabs .= '<a class="pg-btn sm outline" style="margin-left:14px" href="' . e(self::url('front', 'boutique')) . '">🌐 View Front Office</a>';
        $flashHtml = $flash ? '<div class="pg-alert ' . e($flash['type']) . '">' . e($flash['msg']) . '</div>' : '';

        $content = '<link rel="stylesheet" href="' . e(asset('CSS/commerce.css')) . '">'
            . '<div class="pg"><div style="margin-bottom:18px">' . $tabs . '</div>' . $flashHtml . $body . '</div>'
            . '<script src="' . e(asset('js/validation.js')) . '"></script>';
        $title = 'Merchants & Products';
        $activePage = 'merchants';
        $user = new PgUser(current_username());
        require PG_ROOT . '/views/layout_admin.php';
    }

    protected function redirect(string $url): void
    {
        header("Location: $url");
        exit;
    }

    protected function flash(string $type, string $msg): void
    {
        $_SESSION['pg_flash'] = ['type' => $type, 'msg' => $msg];
    }

    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    /** Protection CSRF */
    public static function csrfToken(): string
    {
        return $_SESSION['pg_csrf'] ??= bin2hex(random_bytes(32));
    }

    protected function checkCsrf(): void
    {
        $t = $_POST['csrf'] ?? '';
        if (!is_string($t) || !hash_equals($_SESSION['pg_csrf'] ?? '', $t)) {
            http_response_code(419);
            exit('Session expired or invalid request (CSRF).');
        }
    }

    /** Page réservée aux utilisateurs connectés */
    protected function requireUser(): void
    {
        if (!is_logged()) {
            $this->flash('error', 'Please log in to continue.');
            $this->redirect(login_url());
        }
    }

    /** Back Office réservé aux administrateurs (session du projet commun ou login du module) */
    protected function requireAdmin(): void
    {
        if (!is_admin()) {
            $this->flash('error', 'Access reserved for administrators.');
            $this->redirect(login_url());
        }
    }
}
