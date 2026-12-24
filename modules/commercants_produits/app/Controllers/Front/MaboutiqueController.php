<?php
namespace App\Controllers\Front;

use App\Core\CommercantRules;
use App\Core\Controller;
use App\Models\Commercant;
use App\Models\Produit;

/** Espace d'un utilisateur connecté qui veut devenir commerçant */
class MaboutiqueController extends Controller
{
    private Commercant $model;

    public function __construct()
    {
        $this->requireUser();
        $this->model = new Commercant();
    }

    public function index(): void
    {
        $c = $this->model->findByUser(current_user_id());
        $this->render('front/maboutique/index', [
            'c' => $c,
            'produits' => $c ? (new Produit())->all('', (int)$c['id']) : [],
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
                $this->flash('success', "Your shop has been created. It will be visible after approval by the administrator.");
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
}
