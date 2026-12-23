<?php
namespace App\Controllers\Back;

use App\Core\Controller;
use App\Core\Validator;
use App\Models\Categorie;

class CategorieController extends Controller
{
    private Categorie $model;

    public function __construct()
    {
        $this->requireAdmin();
        $this->model = new Categorie();
    }

    public function index(): void
    {
        $this->render('back/categories/index', ['categories' => $this->model->all(), 'active' => 'categories'], 'back');
    }

    public function create(): void
    {
        $data = []; $errors = [];
        if ($this->isPost()) {
            $this->checkCsrf();
            $data = $this->input();
            $errors = $this->validate($data);
            if (!$errors) {
                $this->model->create($data);
                $this->flash('success', 'Catégorie ajoutée avec succès.');
                $this->redirect(self::url('back', 'categorie'));
            }
        }
        $this->render('back/categories/form', ['data' => $data, 'errors' => $errors, 'id' => null, 'active' => 'categories'], 'back');
    }

    public function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $c = $this->model->find($id);
        if (!$c) { http_response_code(404); exit('Catégorie introuvable.'); }
        $data = $c; $errors = [];
        if ($this->isPost()) {
            $this->checkCsrf();
            $data = $this->input();
            $errors = $this->validate($data, $id);
            if (!$errors) {
                $this->model->update($id, $data);
                $this->flash('success', 'Catégorie modifiée avec succès.');
                $this->redirect(self::url('back', 'categorie'));
            }
        }
        $this->render('back/categories/form', ['data' => $data, 'errors' => $errors, 'id' => $id, 'active' => 'categories'], 'back');
    }

    /** Règle métier : suppression refusée si des produits utilisent la catégorie */
    public function delete(): void
    {
        $this->checkCsrf();
        $id = (int)($_POST['id'] ?? 0);
        if ($this->model->find($id)) {
            $n = $this->model->countProduits($id);
            if ($n > 0) {
                $this->flash('error', "Suppression impossible : $n produit(s) utilisent cette catégorie.");
            } else {
                $this->model->delete($id);
                $this->flash('success', 'Catégorie supprimée.');
            }
        }
        $this->redirect(self::url('back', 'categorie'));
    }

    private function input(): array
    {
        return [
            'nom' => trim((string)($_POST['nom'] ?? '')),
            'description' => trim((string)($_POST['description'] ?? '')),
        ];
    }

    private function validate(array $d, ?int $id = null): array
    {
        $v = (new Validator())
            ->required('nom', $d['nom'], 'Le nom de la catégorie')
            ->length('nom', $d['nom'], 'Le nom de la catégorie', 2, 60);
        if (mb_strlen($d['description']) > 255) $v->add('description', 'La description ne doit pas dépasser 255 caractères.');
        if (!isset($v->errors()['nom']) && $this->model->exists($d['nom'], $id))
            $v->add('nom', 'Cette catégorie existe déjà.');
        return $v->errors();
    }
}
