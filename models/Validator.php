
<?php

class Validator
{
    public static function produit(array $data): array
    {
        $errors = [];

        $nom = trim($data['nom'] ?? '');
        if ($nom === '') {
            $errors['nom'] = 'Le nom est obligatoire.';
        } elseif (mb_strlen($nom) < 3 || mb_strlen($nom) > 100) {
            $errors['nom'] = 'Le nom doit contenir entre 3 et 100 caractères.';
        }

        $prix = $data['prix'] ?? '';
        if ($prix === '' || !is_numeric($prix)) {
            $errors['prix'] = 'Le prix doit être un nombre.';
        } elseif ((float) $prix <= 0) {
            $errors['prix'] = 'Le prix doit être supérieur à 0.';
        }

        $stock = $data['stock'] ?? '';
        if ($stock === '' || filter_var($stock, FILTER_VALIDATE_INT) === false) {
            $errors['stock'] = 'Le stock doit être un nombre entier.';
        } elseif ((int) $stock < 0) {
            $errors['stock'] = 'Le stock ne peut pas être négatif.';
        }

        if (empty($data['id_boutique']) || !ctype_digit((string) $data['id_boutique'])) {
            $errors['id_boutique'] = 'Veuillez choisir une boutique.';
        }

        if (mb_strlen($data['description'] ?? '') > 1000) {
            $errors['description'] = 'La description est trop longue (1000 max).';
        }

        return $errors;
    }

    public static function boutique(array $data): array
    {
        $errors = [];

        $nom = trim($data['nom'] ?? '');
        if ($nom === '') {
            $errors['nom'] = 'Le nom est obligatoire.';
        } elseif (mb_strlen($nom) < 3 || mb_strlen($nom) > 100) {
            $errors['nom'] = 'Le nom doit contenir entre 3 et 100 caractères.';
        }

        $adresse = trim($data['adresse'] ?? '');
        if ($adresse === '') {
            $errors['adresse'] = "L'adresse est obligatoire.";
        }

        $telephone = trim($data['telephone'] ?? '');
        if (!preg_match('/^[0-9]{8}$/', $telephone)) {
            $errors['telephone'] = 'Le téléphone doit contenir exactement 8 chiffres.';
        }

        $horaires = trim($data['horaires'] ?? '');
        if (!preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]-([01][0-9]|2[0-3]):[0-5][0-9]$/', $horaires)) {
            $errors['horaires'] = 'Format attendu : 09:00-19:00.';
        }

        if (mb_strlen($data['description'] ?? '') > 1000) {
            $errors['description'] = 'La description est trop longue (1000 max).';
        }

        return $errors;
    }
}
