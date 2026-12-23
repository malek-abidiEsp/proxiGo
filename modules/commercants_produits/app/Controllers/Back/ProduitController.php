<?php
namespace App\Controllers\Back;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Validator;
use App\Models\Categorie;
use App\Models\Commercant;
use App\Models\Produit;

class ProduitController extends Controller
{
    private Produit $model;
    private Commercant $commercants;
    private Categorie $categories;

    public function __construct()
    {
        $this->requireAdmin();
        $this->model = new Produit();
        $this->commercants = new Commercant();
        $this->categories = new Categorie();
    }

    public function index(): void
    {
        $q = trim($_GET['q'] ?? '');
        $cid = (int)($_GET['commercant'] ?? 0);
        $this->render('back/produits/index', [
            'produits' => $this->model->all($q, $cid),
            'commercants' => $this->commercants->all(),
            'q' => $q, 'cid' => $cid, 'active' => 'produits',
        ], 'back');
    }

    public function create(): void
    {
        $data = ['actif' => 1, 'stock' => 0, 'id_commercant' => (int)($_GET['commercant'] ?? 0), 'id_categorie' => 0];
        $errors = [];
        if ($this->isPost()) {
            $this->checkCsrf();
            $data = $this->input();
            $errors = $this->validate($data);
            if (!$errors) {
                $data['image'] = $this->upload($errors);
                if (!$errors) {
                    $this->model->create($data);
                    $this->flash('success', 'Produit ajouté avec succès.');
                    $this->redirect(self::url('back', 'produit'));
                }
            }
        }
        $this->form($data, $errors, null);
    }

    public function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $p = $this->model->find($id);
        if (!$p) { http_response_code(404); exit('Produit introuvable.'); }
        $data = $p; $errors = [];
        if ($this->isPost()) {
            $this->checkCsrf();
            $data = $this->input();
            $errors = $this->validate($data, $id);
            if (!$errors) {
                $img = $this->upload($errors);
                if (!$errors) {
                    $data['image'] = $img ?? $p['image'];
                    if ($img && $p['image']) $this->removeFile($p['image']);
                    $this->model->update($id, $data);
                    $this->flash('success', 'Produit modifié avec succès.');
                    $this->redirect(self::url('back', 'produit'));
                }
            }
            $data['image'] = $p['image'];
        }
        $this->form($data, $errors, $id);
    }

    public function toggle(): void
    {
        $this->checkCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $p = $this->model->find($id);
        if ($p) {
            if ((int)$p['actif'] === 0 && $p['statut_commercant'] !== 'valide') {
                $this->flash('error', "Impossible d'activer ce produit : le commerçant n'est pas validé.");
            } else {
                $this->model->toggle($id);
                $this->flash('success', 'Visibilité du produit mise à jour.');
            }
        }
        $this->redirect(self::url('back', 'produit'));
    }

    public function delete(): void
    {
        $this->checkCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $p = $this->model->find($id);
        if ($p) {
            if ($p['image']) $this->removeFile($p['image']);
            $this->model->delete($id);
            $this->flash('success', 'Produit supprimé.');
        }
        $this->redirect(self::url('back', 'produit'));
    }

    // ---------------------------------------------------------------

    private function form(array $data, array $errors, ?int $id): void
    {
        // Seuls les commerçants validés peuvent recevoir un produit
        // (en modification, on garde aussi le commerçant actuel pour ne pas casser le formulaire)
        $list = $this->commercants->valides();
        if ($id && !empty($data['id_commercant']) && !in_array((int)$data['id_commercant'], array_map('intval', array_column($list, 'id')), true)) {
            $cur = $this->commercants->find((int)$data['id_commercant']);
            if ($cur) $list[] = $cur;
        }
        $this->render('back/produits/form', [
            'data' => $data, 'errors' => $errors, 'id' => $id, 'commercants' => $list,
            'categories' => $this->categories->simple(), 'active' => 'produits',
        ], 'back');
    }

    private function input(): array
    {
        return [
            'id_commercant' => (int)($_POST['id_commercant'] ?? 0),
            'nom'         => trim((string)($_POST['nom'] ?? '')),
            'description' => trim((string)($_POST['description'] ?? '')),
            'id_categorie' => (int)($_POST['id_categorie'] ?? 0),
            'prix'        => str_replace(',', '.', trim((string)($_POST['prix'] ?? ''))),
            'prix_promo'  => str_replace(',', '.', trim((string)($_POST['prix_promo'] ?? ''))),
            'stock'       => trim((string)($_POST['stock'] ?? '')),
            'actif'       => isset($_POST['actif']) ? 1 : 0,
        ];
    }

    private function validate(array $d, ?int $id = null): array
    {
        $v = (new Validator())
            ->required('nom', $d['nom'], 'Le nom du produit')
            ->length('nom', $d['nom'], 'Le nom du produit', 2, 120)
            ->required('prix', $d['prix'], 'Le prix')
            ->number('prix', $d['prix'], 'Le prix', 0.001)
            ->required('stock', $d['stock'], 'Le stock')
            ->integer('stock', $d['stock'], 'Le stock', 0);

        // La catégorie doit exister (clé étrangère produit.id_categorie)
        if ($d['id_categorie'] <= 0 || !$this->categories->find($d['id_categorie']))
            $v->add('id_categorie', 'Veuillez choisir une catégorie.');

        if (mb_strlen($d['description']) > 1000) $v->add('description', 'La description ne doit pas dépasser 1000 caractères.');

        // Règle métier 1 : le prix promo doit être strictement inférieur au prix
        if ($d['prix_promo'] !== '') {
            $v->number('prix_promo', $d['prix_promo'], 'Le prix promo', 0.001);
            if (!isset($v->errors()['prix']) && !isset($v->errors()['prix_promo']) && (float)$d['prix_promo'] >= (float)$d['prix'])
                $v->add('prix_promo', 'Le prix promo doit être inférieur au prix normal.');
        }

        // Règle métier 2 : commerçant obligatoire ; un produit ne peut être actif que si le commerçant est validé
        $c = $d['id_commercant'] > 0 ? $this->commercants->find($d['id_commercant']) : null;
        if (!$c) {
            $v->add('id_commercant', 'Veuillez choisir un commerçant.');
        } else {
            if ($d['actif'] === 1 && $c['statut'] !== 'valide')
                $v->add('actif', "Ce produit ne peut pas être activé : le commerçant « {$c['nom_boutique']} » n'est pas validé.");
            // Règle métier 3 : nom de produit unique par commerçant
            if (!isset($v->errors()['nom']) && $this->model->exists($d['id_commercant'], $d['nom'], $id))
                $v->add('nom', 'Ce commerçant possède déjà un produit avec ce nom.');
        }
        return $v->errors();
    }

    /** Upload sécurisé (jpg/png/webp, 2 Mo max, vérification MIME réelle) ; retourne le nom stocké ou null */
    private function upload(array &$errors): ?string
    {
        if (empty($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) return null;
        $f = $_FILES['image'];
        $cfg = Database::config();
        if ($f['error'] !== UPLOAD_ERR_OK) { $errors['image'] = "Erreur lors de l'envoi de l'image."; return null; }
        if ($f['size'] > $cfg['max_image_size']) { $errors['image'] = "L'image ne doit pas dépasser 2 Mo."; return null; }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
        if (!$ext) { $errors['image'] = 'Format accepté : JPG, PNG ou WEBP.'; return null; }
        $name = bin2hex(random_bytes(12)) . '.' . $ext;
        if (!is_dir($cfg['upload_dir'])) mkdir($cfg['upload_dir'], 0775, true);
        if (!move_uploaded_file($f['tmp_name'], $cfg['upload_dir'] . $name)) {
            $errors['image'] = "Impossible d'enregistrer l'image.";
            return null;
        }
        return $name;
    }

    private function removeFile(string $name): void
    {
        $path = Database::config()['upload_dir'] . basename($name);
        if (is_file($path)) @unlink($path);
    }
}
