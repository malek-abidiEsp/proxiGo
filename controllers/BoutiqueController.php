<?php

require_once __DIR__ . '/../models/Boutique.php';
require_once __DIR__ . '/../models/Produit.php';
require_once __DIR__ . '/../models/Validator.php';

class BoutiqueController
{
    private Boutique $boutiqueModel;

    public function __construct()
    {
        $this->boutiqueModel = new Boutique();
    }

    public function index(): void
    {
        $boutiques = $this->boutiqueModel->getAll();
        require __DIR__ . '/../views/back/boutique/index.php';
    }

    public function create(): void
    {
        $errors = [];
        $boutique = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $boutique = $_POST;
            $errors = Validator::boutique($_POST);

            if (empty($errors)) {
                $this->boutiqueModel->create($_POST);
                header('Location: index.php?controller=boutique&action=index');
                exit;
            }
        }
        require __DIR__ . '/../views/back/boutique/create.php';
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $boutique = $this->boutiqueModel->getById($id);
        $errors = [];

        if (!$boutique) {
            die('Boutique introuvable');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = Validator::boutique($_POST);

            if (empty($errors)) {
                $this->boutiqueModel->update($id, $_POST);
                header('Location: index.php?controller=boutique&action=index');
                exit;
            }
            $boutique = array_merge($boutique, $_POST);
        }
        require __DIR__ . '/../views/back/boutique/edit.php';
    }

    public function delete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $produitModel = new Produit();

        if ($produitModel->countByBoutique($id) > 0) {
            die('<p style="font-family:Arial;color:#c0392b;padding:30px">
                 Impossible de supprimer: cette boutique contient des produits.
                 <br><a href="index.php?controller=boutique&action=index">← Retour</a></p>');
        }

        $this->boutiqueModel->delete($id);
        header('Location: index.php?controller=boutique&action=index');
        exit;
    }
}