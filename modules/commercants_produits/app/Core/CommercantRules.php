<?php
namespace App\Core;

use App\Models\Commercant;

/** Saisie + validation d'une boutique (utilisé par la demande d'un commerçant côté Front Office) */
class CommercantRules
{
    public static function input(): array
    {
        $d = [];
        foreach (['nom_boutique', 'email', 'telephone', 'ville', 'adresse', 'description'] as $k) {
            $d[$k] = trim((string)($_POST[$k] ?? ''));
        }
        return $d;
    }

    public static function validate(array $d, Commercant $model, ?int $id = null): array
    {
        $v = (new Validator())
            ->required('nom_boutique', $d['nom_boutique'], 'Le nom de la boutique')
            ->length('nom_boutique', $d['nom_boutique'], 'Le nom de la boutique', 3, 100)
            ->required('email', $d['email'], "L'email")
            ->email('email', $d['email'], "L'email")
            ->required('telephone', $d['telephone'], 'Le téléphone')
            ->regex('telephone', $d['telephone'], '/^[2459]\d{7}$/', 'Le téléphone doit contenir 8 chiffres et commencer par 2, 4, 5 ou 9.')
            ->required('ville', $d['ville'], 'La ville')
            ->length('ville', $d['ville'], 'La ville', 2, 80)
            ->required('adresse', $d['adresse'], "L'adresse")
            ->length('adresse', $d['adresse'], "L'adresse", 5, 255);
        if (mb_strlen($d['description']) > 1000) $v->add('description', 'La description ne doit pas dépasser 1000 caractères.');
        if (!isset($v->errors()['nom_boutique']) && $model->exists('nom_boutique', $d['nom_boutique'], $id))
            $v->add('nom_boutique', 'Ce nom de boutique existe déjà.');
        if (!isset($v->errors()['email']) && $model->exists('email', $d['email'], $id))
            $v->add('email', 'Cet email est déjà utilisé par une autre boutique.');
        return $v->errors();
    }
}
