<?php
/** Échappement HTML (anti-XSS) */
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

/** Prix au format tunisien : 18,500 DT */
function dt($v): string { return number_format((float)$v, 3, ',', ' ') . ' DT'; }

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
    return $name ? \App\Core\Database::config()['upload_url'] . rawurlencode(basename($name)) : null;
}

function statut_label(string $s): string
{
    return \App\Models\Commercant::STATUTS[$s] ?? $s;
}
