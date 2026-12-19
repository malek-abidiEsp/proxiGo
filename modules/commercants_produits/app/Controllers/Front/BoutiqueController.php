<?php
namespace App\Controllers\Front;

use App\Core\Controller;
use App\Models\Commercant;
use App\Models\Produit;

class BoutiqueController extends Controller
{
    /** Accueil : catalogue public + recherche + filtre catégorie */
    public function index(): void
    {
        $q = trim($_GET['q'] ?? '');
        $cat = trim($_GET['categorie'] ?? '');
        $p = new Produit();
        $this->render('front/home', [
            'produits' => $p->catalogue($q, $cat),
            'categories' => $p->categories(),
            'commercants' => (new Commercant())->valides(),
            'q' => $q, 'cat' => $cat,
        ]);
    }

    /** Page d'une boutique */
    public function commercant(): void
    {
        $c = (new Commercant())->find((int)($_GET['id'] ?? 0));
        if (!$c || $c['statut'] !== 'valide') { http_response_code(404); exit('Boutique introuvable.'); }
        $this->render('front/commercant', [
            'c' => $c,
            'produits' => (new Produit())->catalogue('', '', (int)$c['id']),
        ]);
    }

    /** Fiche produit */
    public function produit(): void
    {
        $p = (new Produit())->find((int)($_GET['id'] ?? 0));
        if (!$p || (int)$p['actif'] !== 1 || $p['statut_commercant'] !== 'valide') { http_response_code(404); exit('Produit introuvable.'); }
        $this->render('front/produit', ['p' => $p]);
    }
}
