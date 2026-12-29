<?php
require_once __DIR__ . '/../config/database.php';

class Commande
{
    public const STATUTS = ['en_attente', 'payee', 'expediee', 'livree', 'annulee'];

    // Transitions autorisees (regle metier)
    public const TRANSITIONS = [
        'en_attente' => ['payee', 'expediee', 'annulee'],
        'payee'      => ['expediee', 'annulee'],
        'expediee'   => ['livree'],
        'livree'     => [],
        'annulee'    => [],
    ];

    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnexion();
    }

    public function getDb(): PDO
    {
        return $this->db;
    }

    // ---- Produits (lecture seule, table du module Commercants et produits) ----
    // Le prix lu est le prix reellement applique (promo active sinon prix normal).
    public function findProduits(array $ids): array
    {
        if (!$ids) return [];
        $in = implode(',', array_fill(0, count($ids), '?'));
        $st = $this->db->prepare("SELECT p.id, p.nom, COALESCE(CASE WHEN (p.prix_promo IS NOT NULL AND (p.promo_debut IS NULL OR p.promo_debut <= CURDATE()) AND (p.promo_fin IS NULL OR p.promo_fin >= CURDATE())) THEN p.prix_promo END, p.prix) AS prix, p.stock FROM produit p WHERE p.id IN ($in) AND p.actif = 1");
        $st->execute(array_values($ids));
        $rows = [];
        foreach ($st->fetchAll() as $r) $rows[(int)$r['id']] = $r;
        return $rows;
    }

    public function allProduits(): array
    {
        return $this->db->query("SELECT p.id, p.nom, COALESCE(CASE WHEN (p.prix_promo IS NOT NULL AND (p.promo_debut IS NULL OR p.promo_debut <= CURDATE()) AND (p.promo_fin IS NULL OR p.promo_fin >= CURDATE())) THEN p.prix_promo END, p.prix) AS prix, p.stock FROM produit p WHERE p.actif = 1 ORDER BY p.nom")->fetchAll();
    }

    // ---- Creation (appelee dans une transaction par le controller) ----
    public function lockProduits(array $ids): array
    {
        $in = implode(',', array_fill(0, count($ids), '?'));
        $st = $this->db->prepare("SELECT p.id, p.nom, COALESCE(CASE WHEN (p.prix_promo IS NOT NULL AND (p.promo_debut IS NULL OR p.promo_debut <= CURDATE()) AND (p.promo_fin IS NULL OR p.promo_fin >= CURDATE())) THEN p.prix_promo END, p.prix) AS prix, p.stock FROM produit p WHERE p.id IN ($in) AND p.actif = 1 FOR UPDATE");
        $st->execute(array_values($ids));
        $rows = [];
        foreach ($st->fetchAll() as $r) $rows[(int)$r['id']] = $r;
        return $rows;
    }

    public function create(int $userId, float $total, string $adresse, string $tel, string $statut): int
    {
        $st = $this->db->prepare(
            "INSERT INTO commandes (user_id, total, statut, adresse_livraison, telephone)
             VALUES (:u, :t, :s, :a, :tel)"
        );
        $st->execute([':u' => $userId, ':t' => $total, ':s' => $statut, ':a' => $adresse, ':tel' => $tel]);
        return (int) $this->db->lastInsertId();
    }

    public function addItem(int $commandeId, array $produit, int $qte): void
    {
        $this->db->prepare(
            "INSERT INTO commande_items (commande_id, produit_id, nom_produit, prix_unitaire, quantite)
             VALUES (:c, :p, :n, :pr, :q)"
        )->execute([
            ':c' => $commandeId, ':p' => $produit['id'], ':n' => $produit['nom'],
            ':pr' => $produit['prix'], ':q' => $qte,
        ]);
    }

    public function decrementStock(int $produitId, int $qte): void
    {
        $this->db->prepare("UPDATE produit SET stock = stock - :q WHERE id = :id")
                 ->execute([':q' => $qte, ':id' => $produitId]);
    }

    public function restock(int $commandeId): void
    {
        $this->db->prepare(
            "UPDATE produit p JOIN commande_items i ON i.produit_id = p.id
             SET p.stock = p.stock + i.quantite WHERE i.commande_id = :c"
        )->execute([':c' => $commandeId]);
    }

    // ---- Lecture ----
    public function findById(int $id): ?array
    {
        $st = $this->db->prepare(
            "SELECT c.*, u.username, p.methode, p.statut AS paiement_statut, p.carte_last4, p.reference
             FROM commandes c
             JOIN users u ON u.id = c.user_id
             LEFT JOIN paiements p ON p.commande_id = c.id
             WHERE c.id = :id"
        );
        $st->execute([':id' => $id]);
        return $st->fetch() ?: null;
    }

    public function findItems(int $commandeId): array
    {
        $st = $this->db->prepare("SELECT * FROM commande_items WHERE commande_id = :c ORDER BY id");
        $st->execute([':c' => $commandeId]);
        return $st->fetchAll();
    }

    public function findByUser(int $userId): array
    {
        $st = $this->db->prepare(
            "SELECT c.*, p.methode, p.statut AS paiement_statut
             FROM commandes c LEFT JOIN paiements p ON p.commande_id = c.id
             WHERE c.user_id = :u ORDER BY c.created_at DESC, c.id DESC"
        );
        $st->execute([':u' => $userId]);
        return $st->fetchAll();
    }

    // Back office : recherche + filtre statut + pagination
    public function search(string $q, string $statut, int $page, int $perPage): array
    {
        $where = [];
        $params = [];
        if ($q !== '') {
            $where[] = '(u.username LIKE :q OR c.id = :qid)';
            $params[':q'] = '%' . $q . '%';
            $params[':qid'] = ctype_digit($q) ? (int)$q : 0;
        }
        if ($statut !== '' && in_array($statut, self::STATUTS, true)) {
            $where[] = 'c.statut = :s';
            $params[':s'] = $statut;
        }
        $w = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $cnt = $this->db->prepare("SELECT COUNT(*) FROM commandes c JOIN users u ON u.id = c.user_id $w");
        $cnt->execute($params);
        $total = (int) $cnt->fetchColumn();

        $offset = max(0, ($page - 1) * $perPage);
        $st = $this->db->prepare(
            "SELECT c.*, u.username, p.methode, p.statut AS paiement_statut
             FROM commandes c JOIN users u ON u.id = c.user_id
             LEFT JOIN paiements p ON p.commande_id = c.id
             $w ORDER BY c.created_at DESC, c.id DESC
             LIMIT $perPage OFFSET $offset"   // entiers castes par le controller
        );
        $st->execute($params);
        return ['rows' => $st->fetchAll(), 'total' => $total];
    }

    public function stats(): array
    {
        $r = $this->db->query(
            "SELECT COUNT(*) AS nb,
                    COALESCE(SUM(CASE WHEN statut <> 'annulee' THEN total END), 0) AS ca,
                    SUM(statut = 'en_attente') AS en_attente
             FROM commandes"
        )->fetch();
        return ['nb' => (int)$r['nb'], 'ca' => (float)$r['ca'], 'en_attente' => (int)$r['en_attente']];
    }

    public function updateContact(int $id, string $adresse, string $tel): bool
    {
        return $this->db->prepare("UPDATE commandes SET adresse_livraison = :a, telephone = :t WHERE id = :id")
                        ->execute([':a' => $adresse, ':t' => $tel, ':id' => $id]);
    }

    public function delete(int $id): bool
    {
        // commande_items et paiements sont supprimes en cascade
        return $this->db->prepare("DELETE FROM commandes WHERE id = :id")->execute([':id' => $id]);
    }

    public function updateStatut(int $id, string $statut): bool
    {
        return $this->db->prepare("UPDATE commandes SET statut = :s WHERE id = :id")
                        ->execute([':s' => $statut, ':id' => $id]);
    }
}
