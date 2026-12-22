<?php

require_once __DIR__ . '/../models/Produit.php';

class FrontController
{
    private Produit $produitModel;

    public function __construct()
    {
        $this->produitModel = new Produit();
    }

    // Liste des produits (client)
    public function index(): void
    {
        $produits = $this->produitModel->getAll();
        require __DIR__ . '/../views/front/produit/index.php';
    }

    // Détail d'un produit
    public function show(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $produit = $this->produitModel->getById($id);

        if (!$produit) {
            die('Produit introuvable');
        }

        require __DIR__ . '/../views/front/produit/show.php';
    }
}