<?php
namespace App\Core;

use App\Models\Categorie;
use App\Models\Commercant;
use App\Models\Produit;

/** Saisie, validation et upload d'image d'un produit (utilisé par le Back Office et par « Ma boutique ») */
class ProduitService
{
    public static function input(): array
    {
        return [
            'id_commercant' => (int)($_POST['id_commercant'] ?? 0),
            'nom'          => trim((string)($_POST['nom'] ?? '')),
            'description'  => trim((string)($_POST['description'] ?? '')),
            'id_categorie' => (int)($_POST['id_categorie'] ?? 0),
            'prix'         => str_replace(',', '.', trim((string)($_POST['prix'] ?? ''))),
            'prix_promo'   => str_replace(',', '.', trim((string)($_POST['prix_promo'] ?? ''))),
            'promo_debut'  => trim((string)($_POST['promo_debut'] ?? '')),
            'promo_fin'    => trim((string)($_POST['promo_fin'] ?? '')),
            'stock'        => trim((string)($_POST['stock'] ?? '')),
            'actif'        => isset($_POST['actif']) ? 1 : 0,
        ];
    }

    public static function validate(array $d, Produit $products, Categorie $categories, Commercant $merchants, ?int $id = null): array
    {
        $v = (new Validator())
            ->required('nom', $d['nom'], 'Product name')
            ->length('nom', $d['nom'], 'Product name', 2, 120)
            ->required('prix', $d['prix'], 'Price')
            ->number('prix', $d['prix'], 'Price', 0.001)
            ->required('stock', $d['stock'], 'Stock')
            ->integer('stock', $d['stock'], 'Stock', 0);

        // La catégorie doit exister (clé étrangère produit.id_categorie)
        if ($d['id_categorie'] <= 0 || !$categories->find($d['id_categorie']))
            $v->add('id_categorie', 'Please choose a category.');

        if (mb_strlen($d['description']) > 1000) $v->add('description', 'The description must not exceed 1000 characters.');

        // Règle métier : le prix promo doit être strictement inférieur au prix
        if ($d['prix_promo'] !== '') {
            $v->number('prix_promo', $d['prix_promo'], 'Promo price', 0.001);
            if (!isset($v->errors()['prix']) && !isset($v->errors()['prix_promo']) && (float)$d['prix_promo'] >= (float)$d['prix'])
                $v->add('prix_promo', 'The promo price must be lower than the regular price.');
        }

        // Règle métier avancée : période de promotion (dates valides, fin >= début, prix promo obligatoire)
        foreach (['promo_debut' => $d['promo_debut'], 'promo_fin' => $d['promo_fin']] as $k => $val) {
            if ($val !== '' && !self::validDate($val)) $v->add($k, 'Invalid date.');
        }
        if (($d['promo_debut'] !== '' || $d['promo_fin'] !== '') && $d['prix_promo'] === '' && !isset($v->errors()['prix_promo']))
            $v->add('prix_promo', 'Enter a promo price to use promo dates.');
        if ($d['promo_debut'] !== '' && $d['promo_fin'] !== '' && !isset($v->errors()['promo_debut']) && !isset($v->errors()['promo_fin'])
            && $d['promo_fin'] < $d['promo_debut'])
            $v->add('promo_fin', 'The end date must be on or after the start date.');

        // Commerçant obligatoire ; un produit ne peut être actif que si le commerçant est validé
        $c = $d['id_commercant'] > 0 ? $merchants->find($d['id_commercant']) : null;
        if (!$c) {
            $v->add('id_commercant', 'Please choose a merchant.');
        } else {
            if ($d['actif'] === 1 && $c['statut'] !== 'valide')
                $v->add('actif', "This product cannot be activated: the merchant \"{$c['nom_boutique']}\" is not approved.");
            // Nom de produit unique par commerçant
            if (!isset($v->errors()['nom']) && $products->exists($d['id_commercant'], $d['nom'], $id))
                $v->add('nom', 'This merchant already has a product with this name.');
        }
        return $v->errors();
    }

    private static function validDate(string $val): bool
    {
        $dt = \DateTime::createFromFormat('Y-m-d', $val);
        return $dt && $dt->format('Y-m-d') === $val;
    }

    /** Upload sécurisé (jpg/png/webp, 2 Mo max, vérification MIME réelle) ; retourne le nom stocké ou null */
    public static function upload(array &$errors): ?string
    {
        if (empty($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) return null;
        $f = $_FILES['image'];
        $cfg = Database::config();
        if ($f['error'] !== UPLOAD_ERR_OK) { $errors['image'] = 'Error while uploading the image.'; return null; }
        if ($f['size'] > $cfg['max_image_size']) { $errors['image'] = 'The image must not exceed 2 MB.'; return null; }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
        if (!$ext) { $errors['image'] = 'Accepted formats: JPG, PNG or WEBP.'; return null; }
        $name = bin2hex(random_bytes(12)) . '.' . $ext;
        if (!is_dir($cfg['upload_dir'])) mkdir($cfg['upload_dir'], 0775, true);
        if (!move_uploaded_file($f['tmp_name'], $cfg['upload_dir'] . $name)) {
            $errors['image'] = 'Unable to save the image.';
            return null;
        }
        return $name;
    }

    public static function removeFile(?string $name): void
    {
        if (!$name) return;
        $path = Database::config()['upload_dir'] . basename($name);
        if (is_file($path)) @unlink($path);
    }
}
