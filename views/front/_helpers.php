<?php
if (!function_exists('h')) {
    function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
}
if (!function_exists('money')) {
    function money($v): string { return number_format((float)$v, 2, ',', ' ') . ' DT'; }
}
if (!function_exists('statutLabel')) {
    function statutLabel(string $s): string {
        return ['en_attente' => 'Pending', 'payee' => 'Paid', 'expediee' => 'Shipped',
                'livree' => 'Delivered', 'annulee' => 'Cancelled', 'reussi' => 'Successful',
                'echoue' => 'Failed', 'rembourse' => 'Refunded'][$s] ?? $s;
    }
}
if (!function_exists('statutLabelEn')) {
    function statutLabelEn(string $s): string {
        return ['en_attente' => 'Pending', 'payee' => 'Paid', 'expediee' => 'Shipped',
                'livree' => 'Delivered', 'annulee' => 'Cancelled', 'reussi' => 'Successful',
                'echoue' => 'Failed', 'rembourse' => 'Refunded'][$s] ?? $s;
    }
}
if (!function_exists('statutColor')) {
    function statutColor(string $s): string {
        return ['payee' => '#79d99b', 'reussi' => '#79d99b', 'livree' => '#40e0d0', 'expediee' => '#937aff',
                'annulee' => '#ff7777', 'echoue' => '#ff7777', 'rembourse' => '#ffb86b'][$s] ?? '#a5a0b5';
    }
}
