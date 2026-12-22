<?php
require_once __DIR__ . '/../models/Validator.php';

require_once __DIR__ . '/../models/Produit.php';
require_once __DIR__ . '/../models/Boutique.php';

class ProduitController
{
    private Produit $produitModel;
    private Boutique $boutiqueModel;

    public function __construct()
    {
        $this->produitModel  = new Produit();
        $this->boutiqueModel = new Boutique();
    }

   
    public function index(): void
    {
        $produits = $this->produitModel->getAll();
        require __DIR__ . '/../views/back/produit/index.php';
    }
    public function create(): void
    {
        $boutiques = $this->boutiqueModel->getAll();
        $errors = [];
        $produit = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $produit = $_POST;
            $errors = Validator::produit($_POST);
                        if (empty($errors['nom']) && empty($errors['id_boutique'])
                && $this->produitModel->existsInBoutique($_POST['nom'], (int) $_POST['id_boutique'])) {
                $errors['nom'] = 'Ce produit existe déjà dans cette boutique.';
            }

            if (empty($errors)) {
                $this->produitModel->create($_POST);
                header('Location: index.php?controller=produit&action=index');
                exit;
            }
        }

        require __DIR__ . '/../views/back/produit/create.php';
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $produit = $this->produitModel->getById($id);
        $boutiques = $this->boutiqueModel->getAll();
        $errors = [];

        if (!$produit) {
            die('Produit introuvable');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = Validator::produit($_POST);
            

            if (empty($errors)) {
                $this->produitModel->update($id, $_POST);
                header('Location: index.php?controller=produit&action=index');
                exit;
            }
            $produit = array_merge($produit, $_POST);
        }

        require __DIR__ . '/../views/back/produit/edit.php';
    }
    
    public function delete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $this->produitModel->delete($id);
        header('Location: index.php?controller=produit&action=index');
        exit;
    }
}