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
        if ($produitId < 1 || $qte < 1 || $qte > 99) {
            return ['ok' => false, 'errors' => ['Invalid quantity.']];
        }

        $produits = $this->model->findProduits([$produitId]);
        $produit = $produits[$produitId] ?? null;

        if (!$produit) {
            return ['ok' => false, 'errors' => ['Product not found or unavailable.']];
        }

        $cart = &$this->cart();
        $nouvelleQte = ($cart[$produitId] ?? 0) + $qte;

        if ($nouvelleQte > 99 || $nouvelleQte > (int) $produit['stock']) {
            return ['ok' => false, 'errors' => ['Invalid quantity.']];
        }

        $cart[$produitId] = $nouvelleQte;

        return ['ok' => true, 'errors' => []];
    }

    public function updateCart(int $produitId, int $qte): array
    {
        $cart = &$this->cart();

        if (!isset($cart[$produitId])) {
            return ['ok' => false, 'errors' => ['Article absent du panier.']];
        }

        if ($qte <= 0) {
            unset($cart[$produitId]);
            return ['ok' => true, 'errors' => []];
        }

        if ($qte > 99) {
            return ['ok' => false, 'errors' => ['Invalid quantity.']];
        }

        $produits = $this->model->findProduits([$produitId]);
        $produit = $produits[$produitId] ?? null;

        if (!$produit || $qte > (int) $produit['stock']) {
            return ['ok' => false, 'errors' => ['Invalid quantity.']];
        }

        $cart[$produitId] = $qte;

        return ['ok' => true, 'errors' => []];
    }

    public function removeFromCart(int $produitId): void
    {
        $cart = &$this->cart();
        unset($cart[$produitId]);
    }

    public function cartDetails(): array
    {
        $cart = $this->cart();
        $produits = $this->model->findProduits(array_keys($cart));
        $lignes = [];
        $total = 0.0;

        foreach ($cart as $id => $qte) {
            $id = (int) $id;

            if (!isset($produits[$id])) {
                unset($_SESSION['cart'][$id]);
                continue;
            }

            $produit = $produits[$id];
            $prix = (float) $produit['prix_effectif'];
            $sousTotal = round($prix * (int) $qte, 2);
            $total += $sousTotal;

            $lignes[] = [
                'id' => $id,
                'nom' => $produit['nom'],
                'prix' => $prix,
                'prix_original' => (float) $produit['prix'],
                'stock' => (int) $produit['stock'],
                'qte' => (int) $qte,
                'sous_total' => $sousTotal
            ];
        }

        return [
            'lignes' => $lignes,
            'total' => round($total, 2)
        ];
    }

    private function validateCheckout(array $data): array
    {
        $errors = [];
        $adresse = trim((string) ($data['adresse'] ?? ''));
        $telephone = preg_replace('/[\s.-]/', '', (string) ($data['telephone'] ?? ''));
        $methode = (string) ($data['methode'] ?? '');

        if (mb_strlen($adresse) < 10 || mb_strlen($adresse) > 255) {
            $errors['adresse'] = 'Invalid delivery address (10-255 characters).';
        }

        if (!preg_match('/^(\+216)?[2459]\d{7}$/', $telephone)) {
            $errors['telephone'] = 'Invalid Tunisian phone number.';
        }

        if (!in_array($methode, ['carte', 'livraison'], true)) {
            $errors['methode'] = 'Invalid payment method.';
        }

        return $errors;
    }

    public function checkout(int $userId, array $data): array
    {
        if ($userId < 1) {
            return ['ok' => false, 'errors' => ['Login required.']];
        }

        $errors = $this->validateCheckout($data);

        if ($errors) {
            return ['ok' => false, 'errors' => array_values($errors)];
        }

        $cart = $this->cart();

        if (!$cart) {
            return ['ok' => false, 'errors' => ['Your cart is empty.']];
        }

        $db = $this->model->getDb();

        try {
            $db->beginTransaction();

            $produits = $this->model->lockProduits(array_keys($cart));
            $total = 0.0;

            foreach ($cart as $id => $qte) {
                $id = (int) $id;
                $qte = (int) $qte;
                $produit = $produits[$id] ?? null;

                if (!$produit) {
                    throw new RuntimeException('A product in your cart is unavailable.');
                }

                if ($qte < 1 || $qte > 99 || $qte > (int) $produit['stock']) {
                    throw new RuntimeException('Insufficient stock for ' . $produit['nom'] . '.');
                }

                $total += (float) $produit['prix_effectif'] * $qte;
            }

            $total = round($total, 2);

            $telephone = preg_replace('/[\s.-]/', '', (string) $data['telephone']);

            $commandeId = $this->model->create(
                $userId,
                $total,
                trim((string) $data['adresse']),
                $telephone,
                'en_attente'
            );
            $livraisonStmt = $db->prepare("INSERT INTO livraison (commande_id, statut) VALUES (:commande_id, 'en_attente')");
            $livraisonStmt->execute([':commande_id' => $commandeId]);

            foreach ($cart as $id => $qte) {
                $id = (int) $id;
                $qte = (int) $qte;

                $this->model->addItem($commandeId, $produits[$id], $qte);
                $this->model->decrementStock($id, $qte);
            }

            $this->paiementModel->create(
                $commandeId,
                (string) $data['methode'],
                $total,
                'en_attente',
                null
            );

            $db->commit();
            $_SESSION['cart'] = [];

            return ['ok' => true, 'errors' => [], 'id' => $commandeId];
        } catch (Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            error_log('Checkout error: ' . $exception->getMessage());

            return [
                'ok' => false,
                'errors' => [
                    $exception instanceof RuntimeException
                        ? $exception->getMessage()
                        : 'Error while placing the order.'
                ]
            ];
        }
    }

    public function myOrders(int $userId): array
    {
        return $this->model->findByUser($userId);
    }

    public function getOrderFor(int $id, int $userId, bool $isAdmin = false): ?array
    {
        if ($id < 1 || $userId < 1) {
            return null;
        }

        $commande = $this->model->findById($id);

        if (!$commande || (!$isAdmin && (int) $commande['user_id'] !== $userId)) {
            return null;
        }

        $commande['items'] = $this->model->findItems($id);

        return $commande;
    }

    public function cancel(int $id, int $userId, bool $isAdmin = false): array
    {
        $commande = $this->model->findById($id);

        if (!$commande || (!$isAdmin && (int) $commande['user_id'] !== $userId)) {
            return ['ok' => false, 'errors' => ['Order not found.']];
        }

        if (!in_array($commande['statut'], ['en_attente', 'payee'], true)) {
            return ['ok' => false, 'errors' => ['This order can no longer be cancelled.']];
        }

        return $this->changeStatus($id, 'annulee');
    }

    public function payOrder(int $id, int $userId): array
    {
        $commande = $this->model->findById($id);

        if (!$commande || (int) $commande['user_id'] !== $userId) {
            return ['ok' => false, 'errors' => ['Order not found.']];
        }

        if (
            $commande['methode'] !== 'carte' ||
            $commande['statut'] !== 'en_attente' ||
            $commande['paiement_statut'] !== 'en_attente'
        ) {
            return ['ok' => false, 'errors' => ['This order cannot be paid.']];
        }

        return $this->changeStatus($id, 'payee');
    }

    public function updateContact(int $id, int $userId, bool $isAdmin, array $data): array
    {
        $commande = $this->model->findById($id);

        if (!$commande || (!$isAdmin && (int) $commande['user_id'] !== $userId)) {
            return ['ok' => false, 'errors' => ['Order not found.']];
        }

        if (!in_array($commande['statut'], ['en_attente', 'payee'], true)) {
            return ['ok' => false, 'errors' => ['This order can no longer be updated.']];
        }

        $adresse = trim((string) ($data['adresse'] ?? ''));
        $telephone = preg_replace('/[\s.-]/', '', (string) ($data['telephone'] ?? ''));

        if (mb_strlen($adresse) < 10 || mb_strlen($adresse) > 255) {
            return ['ok' => false, 'errors' => ['Invalid delivery address.']];
        }

        if (!preg_match('/^(\+216)?[2459]\d{7}$/', $telephone)) {
            return ['ok' => false, 'errors' => ['Invalid Tunisian phone number.']];
        }

        $updated = $this->model->updateContact($id, $adresse, $telephone);

        return $updated
            ? ['ok' => true, 'errors' => []]
            : ['ok' => false, 'errors' => ['Update failed.']];
    }

    public function deleteOrder(int $id, int $userId, bool $isAdmin): array
    {
        $commande = $this->model->findById($id);

        if (!$commande || (!$isAdmin && (int) $commande['user_id'] !== $userId)) {
            return ['ok' => false, 'errors' => ['Order not found.']];
        }

        if ($commande['statut'] !== 'annulee') {
            return ['ok' => false, 'errors' => ['Only cancelled orders can be deleted.']];
        }

        return $this->model->delete($id)
            ? ['ok' => true, 'errors' => []]
            : ['ok' => false, 'errors' => ['Deletion failed.']];
    }

    public function adminList(string $q, string $statut, int $page, int $perPage = 10): array
    {
        $page = max(1, $page);
        $result = $this->model->search(trim($q), $statut, $page, $perPage);

        return [
            'rows' => $result['rows'],
            'total' => $result['total'],
            'pages' => max(1, (int) ceil($result['total'] / max(1, $perPage))),
            'page' => $page
        ];
    }

    public function stats(): array
    {
        return $this->model->stats();
    }

    public function changeStatus(int $id, string $nouveau): array
    {
        if ($id < 1 || !in_array($nouveau, Commande::STATUTS, true)) {
            return ['ok' => false, 'errors' => ['Invalid order status.']];
        }

        $db = $this->model->getDb();

        try {
            $db->beginTransaction();

            $commande = $this->model->findByIdForUpdate($id);

            if (!$commande) {
                $db->rollBack();
            return ['ok' => false, 'errors' => ['Order not found.']];
            }

            $ancienStatut = $commande['statut'];

            if (!in_array($nouveau, Commande::TRANSITIONS[$ancienStatut] ?? [], true)) {
                $db->rollBack();
                return ['ok' => false, 'errors' => ['Unauthorized status transition.']];
            }

            $this->model->updateStatut($id, $nouveau);

            if ($nouveau === 'annulee') {
                $this->model->restock($id);

                $statutPaiement = ($commande['paiement_statut'] ?? '') === 'reussi'
                    ? 'rembourse'
                    : 'echoue';

                $this->paiementModel->updateStatut($id, $statutPaiement);
            } elseif ($nouveau === 'payee') {
                $this->paiementModel->updateStatut($id, 'reussi');
            } elseif ($nouveau === 'livree' && $commande['methode'] === 'livraison') {
                $this->paiementModel->updateStatut($id, 'reussi');
            }

            $db->commit();

            return ['ok' => true, 'errors' => []];
        } catch (Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            error_log('Order status error: ' . $exception->getMessage());

            return ['ok' => false, 'errors' => ['Error updating order status.']];
        }
    }
}


