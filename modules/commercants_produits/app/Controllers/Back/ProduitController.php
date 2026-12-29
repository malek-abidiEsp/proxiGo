<?php
namespace App\Controllers\Back;

use App\Core\Controller;
use App\Core\ProduitService;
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
        $sort = clean_sort((string)($_GET['sort'] ?? ''), ['nom', 'commercant', 'categorie', 'prix', 'stock', 'date'], 'date');
        $dir = isset($_GET['sort']) ? clean_dir((string)($_GET['dir'] ?? 'asc')) : 'desc';
        $this->render('back/produits/index', [
            'produits' => $this->model->all($q, $cid, $sort, $dir),
            'sort' => $sort, 'dir' => $dir,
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
            $data = ProduitService::input();
            $errors = ProduitService::validate($data, $this->model, $this->categories, $this->commercants);
            if (!$errors) {
                $data['image'] = ProduitService::upload($errors);
                if (!$errors) {
                    $this->model->create($data);
                    $this->flash('success', 'Product added successfully.');
                    $this->redirect(self::url('back', 'produit'));
                }
            }
        }
        $this->form($data, $errors, null);
    }

    public function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $p = $this->model->find($id, true);
        if (!$p) { http_response_code(404); exit('Product not found.'); }
        $data = $p; $errors = [];
        if ($this->isPost()) {
            $this->checkCsrf();
            $data = ProduitService::input();
            $errors = ProduitService::validate($data, $this->model, $this->categories, $this->commercants, $id);
            if (!$errors) {
                $img = ProduitService::upload($errors);
                if (!$errors) {
                    $data['image'] = $img ?? $p['image'];
                    if ($img && $p['image']) ProduitService::removeFile($p['image']);
                    $this->model->update($id, $data);
                    $this->flash('success', 'Product updated successfully.');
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
                $this->flash('error', 'Cannot activate this product: the merchant is not approved.');
            } else {
                $this->model->toggle($id);
                $this->flash('success', 'Product visibility updated.');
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
            ProduitService::removeFile($p['image']);
            $this->model->delete($id);
            $this->flash('success', 'Product deleted.');
        }
        $this->redirect(self::url('back', 'produit'));
    }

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
}
