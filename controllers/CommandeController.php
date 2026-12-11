<?php
require_once __DIR__ . '/../models/Commande.php';
require_once __DIR__ . '/../models/Paiement.php';

class CommandeController
{
    private Commande $model;
    private Paiement $paiementModel;

    public function __construct()
    {
        $this->model = new Commande();
        $this->paiementModel = new Paiement();
    }

    // ================= PANIER (stocke en session) =================

    private function &cart(): array
    {
        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        return $_SESSION['cart'];
    }

    public function catalogue(): array
    {
        return $this->model->allProduits();
    }

    public function addToCart(int $produitId, int $qte): array
    {
        if ($qte < 1 || $qte > 99) return ['ok' => false, 'errors' => ['Quantité invalide (1 à 99).']];

        $p = $this->model->findProduits([$produitId])[$produitId] ?? null;
        if (!$p) return ['ok' => false, 'errors' => ['Produit introuvable.']];

        $cart = &$this->cart();
        $nouvelle = ($cart[$produitId] ?? 0) + $qte;
        if ($nouvelle > (int)$p['stock']) {
            return ['ok' => false, 'errors' => ["Stock insuffisant pour « {$p['nom']} » (disponible : {$p['stock']})."]];
        }
        $cart[$produitId] = $nouvelle;
        return ['ok' => true, 'errors' => []];
    }

    public function updateCart(int $produitId, int $qte): array
    {
        $cart = &$this->cart();
        if (!isset($cart[$produitId])) return ['ok' => false, 'errors' => ['Article absent du panier.']];

        if ($qte <= 0) {
            unset($cart[$produitId]);
            return ['ok' => true, 'errors' => []];
        }
        $p = $this->model->findProduits([$produitId])[$produitId] ?? null;
        if (!$p || $qte > (int)$p['stock']) {
            return ['ok' => false, 'errors' => ['Quantité supérieure au stock disponible.']];
        }
        $cart[$produitId] = min($qte, 99);
        return ['ok' => true, 'errors' => []];
    }

    public function removeFromCart(int $produitId): void
    {
        $cart = &$this->cart();
        unset($cart[$produitId]);
    }

    // Lignes du panier avec prix lus en base (jamais depuis le client)
    public function cartDetails(): array
    {
        $cart = $this->cart();
        $produits = $this->model->findProduits(array_keys($cart));
        $lignes = [];
        $total = 0.0;
        foreach ($cart as $id => $qte) {
            if (!isset($produits[$id])) { unset($_SESSION['cart'][$id]); continue; }
            $p = $produits[$id];
            $sous = round((float)$p['prix'] * $qte, 2);
            $total += $sous;
            $lignes[] = ['id' => $id, 'nom' => $p['nom'], 'prix' => (float)$p['prix'],
                         'stock' => (int)$p['stock'], 'qte' => $qte, 'sous_total' => $sous];
        }
        return ['lignes' => $lignes, 'total' => round($total, 2)];
    }

    // ================= VALIDATION =================

    private function validateCheckout(array $d): array
    {
        $e = [];
        $adresse = trim($d['adresse'] ?? '');
        $tel = preg_replace('/[\s.-]/', '', $d['telephone'] ?? '');
        $methode = $d['methode'] ?? '';

        if (mb_strlen($adresse) < 10 || mb_strlen($adresse) > 255) $e['adresse'] = "Adresse de livraison invalide (10 à 255 caractères).";
        if (!preg_match('/^(\+216)?[2459]\d{7}$/', $tel)) $e['telephone'] = "Numéro de téléphone tunisien invalide.";
        if (!in_array($methode, ['carte', 'livraison'], true)) $e['methode'] = "Méthode de paiement invalide.";

        return $e;
    }

    // ================= CHECKOUT =================

    public function checkout(int $userId, array $data): array
    {
        $errors = $this->validateCheckout($data);
        if ($errors) return ['ok' => false, 'errors' => $errors];

        $cart = $this->cart();
        if (!$cart) return ['ok' => false, 'errors' => ['panier' => "Votre panier est vide."]];

        $db = $this->model->getDb();
        try {
            $db->beginTransaction();

            // Verrouille les produits : evite de vendre deux fois le dernier article
            $produits = $this->model->lockProduits(array_keys($cart));
            $total = 0.0;
            foreach ($cart as $id => $qte) {
                $p = $produits[$id] ?? null;
                if (!$p) throw new RuntimeException("Un produit de votre panier n'existe plus.");
                if ($qte > (int)$p['stock']) throw new RuntimeException("Stock insuffisant pour « {$p['nom']} » (disponible : {$p['stock']}).");
                $total += (float)$p['prix'] * $qte;
            }
            $total = round($total, 2);

            $methode = $data['methode'];

            // Paiement en ligne : delegue a un service de paiement externe (aucune donnee de carte ici).
            // La commande reste en_attente jusqu'a la confirmation du service (voir payOrder / webhook).
            $commandeId = $this->model->create(
                $userId, $total, trim($data['adresse']),
                preg_replace('/[\s.-]/', '', $data['telephone']),
                'en_attente'
            );
            foreach ($cart as $id => $qte) {
                $this->model->addItem($commandeId, $produits[$id], (int)$qte);
                $this->model->decrementStock((int)$id, (int)$qte);
            }

            $this->paiementModel->create($commandeId, $methode, $total, 'en_attente', null);

            $db->commit();
            $_SESSION['cart'] = [];
            return ['ok' => true, 'errors' => [], 'id' => $commandeId];
        } catch (RuntimeException $ex) {
            if ($db->inTransaction()) $db->rollBack();
            return ['ok' => false, 'errors' => ['stock' => $ex->getMessage()]];
        } catch (Throwable $ex) {
            if ($db->inTransaction()) $db->rollBack();
            error_log('Checkout error: ' . $ex->getMessage());
            return ['ok' => false, 'errors' => ['serveur' => "Erreur lors de l'enregistrement de la commande."]];
        }
    }

    // ================= FRONT OFFICE =================

    public function myOrders(int $userId): array
    {
        return $this->model->findByUser($userId);
    }

    // Retourne null si la commande n'appartient pas a l'utilisateur (sauf admin)
    public function getOrderFor(int $id, int $userId, bool $isAdmin = false): ?array
    {
        $c = $this->model->findById($id);
        if (!$c || (!$isAdmin && (int)$c['user_id'] !== $userId)) return null;
        $c['items'] = $this->model->findItems($id);
        return $c;
    }

    public function cancel(int $id, int $userId, bool $isAdmin = false): array
    {
        $c = $this->model->findById($id);
        if (!$c || (!$isAdmin && (int)$c['user_id'] !== $userId)) {
            return ['ok' => false, 'errors' => ['Commande introuvable.']];
        }
        // Le client ne peut annuler que tant que la commande n'est pas expediee
        if (!in_array($c['statut'], ['en_attente', 'payee'], true)) {
            return ['ok' => false, 'errors' => ["Cette commande ne peut plus être annulée."]];
        }
        return $this->changeStatus($id, 'annulee');
    }

    // Retour du service de paiement (SIMULE ici) : confirme le paiement en ligne d'une commande en attente.
    // En production, cette action serait appelee par le webhook signe du service de paiement.
    public function payOrder(int $id, int $userId): array
    {
        $c = $this->model->findById($id);
        if (!$c || (int)$c['user_id'] !== $userId) {
            return ['ok' => false, 'errors' => ['Commande introuvable.']];
        }
        if ($c['methode'] !== 'carte' || $c['statut'] !== 'en_attente' || $c['paiement_statut'] !== 'en_attente') {
            return ['ok' => false, 'errors' => ["Cette commande n'est pas en attente de paiement en ligne."]];
        }
        return $this->changeStatus($id, 'payee');
    }

    // UPDATE : modifier adresse / telephone tant que la commande n'est pas expediee
    public function updateContact(int $id, int $userId, bool $isAdmin, array $d): array
    {
        $c = $this->model->findById($id);
        if (!$c || (!$isAdmin && (int)$c['user_id'] !== $userId)) {
            return ['ok' => false, 'errors' => ['Commande introuvable.']];
        }
        if (!in_array($c['statut'], ['en_attente', 'payee'], true)) {
            return ['ok' => false, 'errors' => ["Cette commande ne peut plus être modifiée."]];
        }
        $adresse = trim($d['adresse'] ?? '');
        $tel = preg_replace('/[\s.-]/', '', $d['telephone'] ?? '');
        if (mb_strlen($adresse) < 10 || mb_strlen($adresse) > 255) {
            return ['ok' => false, 'errors' => ["Adresse de livraison invalide (10 à 255 caractères)."]];
        }
        if (!preg_match('/^(\+216)?[2459]\d{7}$/', $tel)) {
            return ['ok' => false, 'errors' => ["Numéro de téléphone tunisien invalide."]];
        }
        $this->model->updateContact($id, $adresse, $tel);
        return ['ok' => true, 'errors' => []];
    }

    // DELETE : le client supprime une commande annulee ; l'admin aussi une commande livree
    public function deleteOrder(int $id, int $userId, bool $isAdmin): array
    {
        $c = $this->model->findById($id);
        if (!$c || (!$isAdmin && (int)$c['user_id'] !== $userId)) {
            return ['ok' => false, 'errors' => ['Commande introuvable.']];
        }
        $allowed = $isAdmin ? ['annulee', 'livree'] : ['annulee'];
        if (!in_array($c['statut'], $allowed, true)) {
            return ['ok' => false, 'errors' => ["Suppression impossible : annulez d'abord la commande."]];
        }
        $this->model->delete($id);
        return ['ok' => true, 'errors' => []];
    }

    // ================= BACK OFFICE =================

    public function adminList(string $q, string $statut, int $page, int $perPage = 10): array
    {
        $page = max(1, $page);
        $res = $this->model->search(trim($q), $statut, $page, $perPage);
        $res['pages'] = max(1, (int) ceil($res['total'] / $perPage));
        $res['page'] = $page;
        return $res;
    }

    public function stats(): array
    {
        return $this->model->stats();
    }

    public function changeStatus(int $id, string $nouveau): array
    {
        $c = $this->model->findById($id);
        if (!$c) return ['ok' => false, 'errors' => ['Commande introuvable.']];
        if (!in_array($nouveau, Commande::STATUTS, true)
            || !in_array($nouveau, Commande::TRANSITIONS[$c['statut']] ?? [], true)) {
            return ['ok' => false, 'errors' => ["Transition « {$c['statut']} → $nouveau » non autorisée."]];
        }

        $db = $this->model->getDb();
        try {
            $db->beginTransaction();
            $this->model->updateStatut($id, $nouveau);

            if ($nouveau === 'annulee') {
                $this->model->restock($id);
                // Carte deja debitee -> remboursement ; paiement a la livraison -> echoue
                $this->paiementModel->updateStatut($id, $c['paiement_statut'] === 'reussi' ? 'rembourse' : 'echoue');
            } elseif ($nouveau === 'livree' && $c['methode'] === 'livraison') {
                $this->paiementModel->updateStatut($id, 'reussi'); // encaisse a la livraison
            } elseif ($nouveau === 'payee') {
                $this->paiementModel->updateStatut($id, 'reussi');
            }
            $db->commit();
            return ['ok' => true, 'errors' => []];
        } catch (Throwable $ex) {
            if ($db->inTransaction()) $db->rollBack();
            error_log('Status change error: ' . $ex->getMessage());
            return ['ok' => false, 'errors' => ['Erreur lors de la mise à jour.']];
        }
    }
}
