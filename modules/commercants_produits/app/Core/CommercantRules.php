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
            ->required('nom_boutique', $d['nom_boutique'], 'Shop name')
            ->length('nom_boutique', $d['nom_boutique'], 'Shop name', 3, 100)
            ->required('email', $d['email'], 'Email')
            ->email('email', $d['email'], 'Email')
            ->required('telephone', $d['telephone'], 'Phone')
            ->regex('telephone', $d['telephone'], '/^[2459]\d{7}$/', 'The phone number must have 8 digits and start with 2, 4, 5 or 9.')
            ->required('ville', $d['ville'], 'City')
            ->length('ville', $d['ville'], 'City', 2, 80)
            ->required('adresse', $d['adresse'], 'Address')
            ->length('adresse', $d['adresse'], 'Address', 5, 255);
        if (mb_strlen($d['description']) > 1000) $v->add('description', 'The description must not exceed 1000 characters.');
        if (!isset($v->errors()['nom_boutique']) && $model->exists('nom_boutique', $d['nom_boutique'], $id))
            $v->add('nom_boutique', 'This shop name already exists.');
        if (!isset($v->errors()['email']) && $model->exists('email', $d['email'], $id))
            $v->add('email', 'This email is already used by another shop.');
        return $v->errors();
    }
}
