<?php
namespace App\Controllers\Back;

use App\Core\Controller;
use App\Models\Commercant;
use App\Models\Produit;

class ShopController extends Controller
{
    public function __construct()
    {
        $this->requireAdmin();
    }

    public function index(): void
    {
        $q = trim($_GET['q'] ?? '');
        $categorie = trim($_GET['categorie'] ?? '');
        $commercantId = (int)($_GET['commercant'] ?? 0);
        $produit = new Produit();

        $this->render('back/shop/index', [
            'produits' => $produit->catalogue($q, $categorie, $commercantId),
            'categories' => $produit->categories(),
            'commercants' => (new Commercant())->valides(),
            'q' => $q,
            'categorie' => $categorie,
            'commercantId' => $commercantId,
            'active' => 'shop',
        ], 'back');
    }
}