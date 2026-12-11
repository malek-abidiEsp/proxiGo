<?php
if (!function_exists('h')) {
    function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
}
if (!function_exists('money')) {
    function money($v): string { return number_format((float)$v, 2, ',', ' ') . ' DT'; }
}
if (!function_exists('statutLabel')) {
    function statutLabel(string $s): string {
        return ['en_attente' => 'En attente', 'payee' => 'Payée', 'expediee' => 'Expédiée',
                'livree' => 'Livrée', 'annulee' => 'Annulée', 'reussi' => 'Réussi',
                'echoue' => 'Échoué', 'rembourse' => 'Remboursé'][$s] ?? $s;
    }
}
if (!function_exists('statutColor')) {
    function statutColor(string $s): string {
        return ['payee' => '#79d99b', 'reussi' => '#79d99b', 'livree' => '#40e0d0', 'expediee' => '#937aff',
                'annulee' => '#ff7777', 'echoue' => '#ff7777', 'rembourse' => '#ffb86b'][$s] ?? '#a5a0b5';
    }
}
