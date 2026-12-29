<?php
namespace App\Controllers\Front;

use App\Core\CommercantRules;
use App\Core\Controller;
use App\Core\ProduitService;
use App\Models\Categorie;
use App\Models\Commercant;
use App\Models\Produit;

/** Espace d'un utilisateur connecté : sa boutique et ses produits */
class MaboutiqueController extends Controller
{
    private Commercant $model;
    private Produit $products;
    private Categorie $categories;

    public function __construct()
    {
        $this->requireUser();
        $this->model = new Commercant();
        $this->products = new Produit();
        $this->categories = new Categorie();
    }

    public function index(): void
    {
        $c = $this->model->findByUser(current_user_id());
        $this->render('front/maboutique/index', [
            'c' => $c,
            'produits' => $c ? $this->products->all('', (int)$c['id']) : [],
        ]);
    }

    /** Demande de création : la boutique est créée "en attente", l'admin la valide ensuite */
    public function create(): void
    {
        if ($this->model->findByUser(current_user_id())) {
            $this->flash('error', 'You already have a shop.');
            $this->redirect(self::url('front', 'maboutique'));
        }
        $data = []; $errors = [];
        if ($this->isPost()) {
            $this->checkCsrf();
            $data = CommercantRules::input();
            $errors = CommercantRules::validate($data, $this->model);
            if (!$errors) {
                $this->model->createForUser(current_user_id(), $data);
                $this->flash('success', 'Your shop has been created. It will be visible after approval by the administrator.');
                $this->redirect(self::url('front', 'maboutique'));
            }
        }
        $this->render('front/maboutique/form', ['data' => $data, 'errors' => $errors, 'edit' => false]);
    }

    public function edit(): void
    {
        $c = $this->model->findByUser(current_user_id());
        if (!$c) $this->redirect(self::url('front', 'maboutique', 'create'));
        $data = $c; $errors = [];
        if ($this->isPost()) {
            $this->checkCsrf();
            $data = CommercantRules::input();
            $errors = CommercantRules::validate($data, $this->model, (int)$c['id']);
            if (!$errors) {
                $this->model->updateInfo((int)$c['id'], $data);
                $this->flash('success', 'Shop information updated.');
                $this->redirect(self::url('front', 'maboutique'));
            }
        }
        $this->render('front/maboutique/form', ['data' => $data, 'errors' => $errors, 'edit' => true]);
    }

    // ---------- Produits de ma boutique (règle de propriété : uniquement les produits de SA boutique) ----------

    public function addProduct(): void
    {
        $shop = $this->approvedShop();
        $data = ['actif' => 1, 'stock' => 0, 'id_categorie' => 0];
        $errors = [];
        if ($this->isPost()) {
            $this->checkCsrf();
            $data = ProduitService::input();
            $data['id_commercant'] = (int)$shop['id'];
            $errors = ProduitService::validate($data, $this->products, $this->categories, $this->model);
            if (!$errors) {
                $data['image'] = ProduitService::upload($errors);
                if (!$errors) {
                    $this->products->create($data);
                    $this->flash('success', 'Product added to your shop.');
                    $this->redirect(self::url('front', 'maboutique'));
                }
            }
        }
        $this->productForm($data, $errors, null);
    }

    public function editProduct(): void
    {
        $shop = $this->approvedShop();
        $id = (int)($_GET['id'] ?? 0);
        $p = $this->ownProduct($id, $shop);
        $data = $p; $errors = [];
        if ($this->isPost()) {
            $this->checkCsrf();
            $data = ProduitService::input();
            $data['id_commercant'] = (int)$shop['id'];
            $errors = ProduitService::validate($data, $this->products, $this->categories, $this->model, $id);
            if (!$errors) {
                $img = ProduitService::upload($errors);
                if (!$errors) {
                    $data['image'] = $img ?? $p['image'];
                    if ($img && $p['image']) ProduitService::removeFile($p['image']);
                    $this->products->update($id, $data);
                    $this->flash('success', 'Product updated.');
                    $this->redirect(self::url('front', 'maboutique'));
                }
            }
            $data['image'] = $p['image'];
        }
        $this->productForm($data, $errors, $id);
    }

    public function toggleProduct(): void
    {
        $this->checkCsrf();
        $shop = $this->approvedShop();
        $p = $this->ownProduct((int)($_POST['id'] ?? 0), $shop);
        $this->products->toggle((int)$p['id']);
        $this->flash('success', 'Product visibility updated.');
        $this->redirect(self::url('front', 'maboutique'));
    }

    public function deleteProduct(): void
    {
        $this->checkCsrf();
        $shop = $this->approvedShop();
        $p = $this->ownProduct((int)($_POST['id'] ?? 0), $shop);
        ProduitService::removeFile($p['image']);
        $this->products->delete((int)$p['id']);
        $this->flash('success', 'Product deleted.');
        $this->redirect(self::url('front', 'maboutique'));
    }

    private function productForm(array $data, array $errors, ?int $id): void
    {
        $this->render('front/maboutique/product_form', [
            'data' => $data, 'errors' => $errors, 'id' => $id, 'categories' => $this->categories->simple(),
        ]);
    }

    /** Règle métier : seul un commerçant dont la boutique est validée peut gérer ses produits */
    private function approvedShop(): array
    {
        $c = $this->model->findByUser(current_user_id());
        if (!$c) {
            $this->flash('error', 'Create your shop first.');
            $this->redirect(self::url('front', 'maboutique', 'create'));
        }
        if ($c['statut'] !== 'valide') {
            $this->flash('error', 'Your shop must be approved by the administrator before you can manage products.');
            $this->redirect(self::url('front', 'maboutique'));
        }
        return $c;
    }

    /** Règle de propriété : on ne touche qu'aux produits de sa propre boutique */
    private function ownProduct(int $id, array $shop): array
    {
        $p = $this->products->find($id, true);
        if (!$p || (int)$p['id_commercant'] !== (int)$shop['id']) {
            http_response_code(403);
            exit('You can only manage the products of your own shop.');
        }
        return $p;
    }
}
