<?php
/** Échappement HTML (anti-XSS) */
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

/** Price format: 18.500 TND */
function dt($v): string { return number_format((float)$v, 3, '.', ',') . ' TND'; }

/** Ancienne valeur d'un champ de formulaire */
function old(array $data, string $k, $default = '') { return $data[$k] ?? $default; }

/** URL interne : url('back','produit','edit',['id'=>3]) */
function url(string $area, string $c, string $a = 'index', array $p = []): string
{
    return \App\Core\Controller::url($area, $c, $a, $p);
}

function csrf(): string { return '<input type="hidden" name="csrf" value="' . e(\App\Core\Controller::csrfToken()) . '">'; }

/** Bloc d'erreur serveur sous un champ */
function err(array $errors, string $k): string
{
    return isset($errors[$k]) ? '<div class="err">' . e($errors[$k]) . '</div>' : '';
}
function fcls(array $errors, string $k): string { return isset($errors[$k]) ? 'field has-error' : 'field'; }

/** URL publique de l'image produit (ou null) */
function img_url(?string $name): ?string
{
    return $name ? asset('uploads/produits/' . rawurlencode(basename($name))) : null;
}

function statut_label(string $s): string
{
    return \App\Models\Commercant::STATUTS[$s] ?? $s;
}

/** Slug de catégorie -> nom du fichier d'illustration par défaut */
function categorie_slug(string $c): string
{
    $s = mb_strtolower(trim($c));
    $s = strtr($s, ['é' => 'e', 'è' => 'e', 'ê' => 'e', 'à' => 'a', 'â' => 'a', 'î' => 'i', 'ï' => 'i', 'ô' => 'o', 'û' => 'u', 'ù' => 'u', 'ç' => 'c']);
    $s = trim(preg_replace('/[^a-z]+/', '-', $s), '-');
    $alias = [
        'boisson' => 'boissons', 'fruit-sec' => 'fruits-secs', 'fruits-sec' => 'fruits-secs',
        'viennoiserie' => 'boulangerie', 'viennoiseries' => 'boulangerie', 'pain' => 'boulangerie',
        'pharmacie' => 'parapharmacie', 'gateau' => 'patisserie', 'gateaux' => 'patisserie',
        'grocery' => 'epicerie', 'bakery' => 'boulangerie', 'pastry' => 'patisserie', 'dried-fruits' => 'fruits-secs',
        'health-care' => 'parapharmacie', 'health-beauty' => 'parapharmacie', 'drinks' => 'boissons', 'beverages' => 'boissons',
    ];
    $s = $alias[$s] ?? $s;
    return in_array($s, ['epicerie', 'boulangerie', 'patisserie', 'fruits-secs', 'parapharmacie', 'boissons'], true) ? $s : 'default';
}

/** Image du produit : photo uploadée, sinon illustration de sa catégorie (aux couleurs du template) */
function produit_image(array $p): string
{
    return img_url($p['image'] ?? null) ?? asset('images/categories/' . categorie_slug((string)($p['categorie'] ?? '')) . '.svg');
}

/** Chemin d'un fichier du dossier assets du module */
function asset(string $path): string { return PG_ASSETS . ltrim($path, '/'); }

/** Admin : session du projet commun ($_SESSION['role']) ou login autonome du module */
function is_admin(): bool
{
    if (($_SESSION['role'] ?? '') === 'admin') return true;
    return (int)($_SESSION['user']['role_id'] ?? 0) === 1;
}

function is_logged(): bool { return !empty($_SESSION['user_id']) || !empty($_SESSION['user']); }

function current_username(): string
{
    if (!empty($_SESSION['user']['username'])) return (string)$_SESSION['user']['username'];
    if (!empty($_SESSION['username'])) return (string)$_SESSION['username'];
    if (!empty($_SESSION['user_id'])) {
        try {
            $st = \App\Core\Database::get()->prepare('SELECT username FROM users WHERE id = ?');
            $st->execute([(int)$_SESSION['user_id']]);
            return (string)($st->fetchColumn() ?: '');
        } catch (\Throwable $e) { return ''; }
    }
    return '';
}

function login_url(): string
{
    if (PG_INTEGRATED) return 'index.php?action=login';
    return PG_IN_REPO ? '../../index.php?action=login' : url('front', 'auth', 'login');
}

function logout_url(): string
{
    if (PG_INTEGRATED) return 'index.php?action=logout';
    return PG_IN_REPO ? '../../index.php?action=logout' : url('front', 'auth', 'logout');
}

/** Lien vers le Back Office du module : version intégrée (avec la sidebar du projet) quand le module est dans le repo commun */
function admin_url(): string
{
    if (PG_INTEGRATED) return url('back', 'commercant');
    return PG_IN_REPO ? '../../index.php?module=commercants&area=back' : url('back', 'commercant');
}

/** Id de l'utilisateur connecté (session du projet commun ou login autonome du module) */
function current_user_id(): int
{
    return (int)($_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? 0);
}

/** Champs cachés d'un formulaire GET : gardent le routage (y compris ?module=commercants en mode intégré) */
function route_fields(string $area, string $c): string
{
    $m = PG_INTEGRATED ? '<input type="hidden" name="module" value="commercants">' : '';
    return $m . '<input type="hidden" name="area" value="' . e($area) . '"><input type="hidden" name="c" value="' . e($c) . '">';
}

/** Valeur de tri autorisée (liste blanche) */
function clean_sort(string $sort, array $allowed, string $default): string
{
    return in_array($sort, $allowed, true) ? $sort : $default;
}

function clean_dir(string $dir): string { return strtolower($dir) === 'asc' ? 'asc' : 'desc'; }

/** Titre de colonne cliquable pour trier (conserve les autres paramètres : recherche, filtres...) */
function sort_link(string $label, string $key, string $sort, string $dir): string
{
    $next = ($sort === $key && $dir === 'asc') ? 'desc' : 'asc';
    $arrow = $sort === $key ? ($dir === 'asc' ? ' ▲' : ' ▼') : '';
    $params = array_merge($_GET, ['sort' => $key, 'dir' => $next]);
    return '<a href="?' . e(http_build_query($params)) . '" style="color:inherit">' . e($label) . $arrow . '</a>';
}
