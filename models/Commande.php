<?php
require_once __DIR__ . '/../config/database.php';

class Commande
{
    public const STATUTS = ['en_attente', 'payee', 'expediee', 'livree', 'annulee'];

    public const TRANSITIONS = [
        'en_attente' => ['payee', 'expediee', 'annulee'],
        'payee' => ['expediee', 'annulee'],
        'expediee' => ['livree'],
        'livree' => [],
        'annulee' => []
    ];

    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getDb(): PDO
    {
        return $this->db;
    }

    public function findProduits(array $ids): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids), fn($id) => $id > 0)));

        if (!$ids) {
            return [];
        }

        $in = implode(',', array_fill(0, count($ids), '?'));

        $sql = "SELECT id, nom, prix, prix_promo, COALESCE(stock, 0) AS stock,
                       CASE WHEN prix_promo IS NOT NULL AND prix_promo > 0 AND prix_promo < prix
                            THEN prix_promo ELSE prix END AS prix_effectif
                FROM produit
                WHERE id IN ($in) AND actif = 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($ids);

        $rows = [];

        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $rows[(int) $row['id']] = $row;
        }

        return $rows;
    }

    public function allProduits(): array
    {
        $sql = "SELECT id, nom, description, prix, prix_promo,
                       CASE WHEN prix_promo IS NOT NULL AND prix_promo > 0 AND prix_promo < prix
                            THEN prix_promo ELSE prix END AS prix_effectif,
                       COALESCE(stock, 0) AS stock, image
                FROM produit
                WHERE actif = 1
                ORDER BY nom";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function lockProduits(array $ids): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids), fn($id) => $id > 0)));

        if (!$ids) {
            return [];
        }

        sort($ids);
        $in = implode(',', array_fill(0, count($ids), '?'));

        $sql = "SELECT id, nom, prix, prix_promo,
                       CASE WHEN prix_promo IS NOT NULL AND prix_promo > 0 AND prix_promo < prix
                            THEN prix_promo ELSE prix END AS prix_effectif,
                       COALESCE(stock, 0) AS stock
                FROM produit
                WHERE id IN ($in) AND actif = 1
                ORDER BY id
                FOR UPDATE";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($ids);

        $rows = [];

        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $rows[(int) $row['id']] = $row;
        }

        return $rows;
    }

    public function create(int $userId, float $total, string $adresse, string $tel, string $statut): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO commandes (user_id, total, statut, adresse_livraison, telephone)
             VALUES (:user_id, :total, :statut, :adresse, :telephone)"
        );

        $stmt->execute([
            ':user_id' => $userId,
            ':total' => number_format($total, 2, '.', ''),
            ':statut' => $statut,
            ':adresse' => $adresse,
            ':telephone' => $tel
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function addItem(int $commandeId, array $produit, int $qte): void
    {
        $stmt = $this->db->prepare(
            "INSERT INTO commande_items (commande_id, produit_id, nom_produit, prix_unitaire, quantite)
             VALUES (:commande_id, :produit_id, :nom, :prix, :quantite)"
        );

        $stmt->execute([
            ':commande_id' => $commandeId,
            ':produit_id' => (int) $produit['id'],
            ':nom' => $produit['nom'],
            ':prix' => number_format((float) $produit['prix_effectif'], 2, '.', ''),
            ':quantite' => $qte
        ]);
    }

    public function decrementStock(int $produitId, int $qte): void
    {
        $stmt = $this->db->prepare(
            "UPDATE produit
             SET stock = COALESCE(stock, 0) - :quantite_set
             WHERE id = :id AND actif = 1 AND COALESCE(stock, 0) >= :quantite_check"
        );

        $stmt->execute([
            ':quantite_set' => $qte,
            ':quantite_check' => $qte,
            ':id' => $produitId
        ]);

        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException('Stock has changed. Please check the available quantities.');
        }
    }

    public function restock(int $commandeId): void
    {
        $stmt = $this->db->prepare(
            "UPDATE produit p
             INNER JOIN commande_items i ON i.produit_id = p.id
             SET p.stock = COALESCE(p.stock, 0) + i.quantite
             WHERE i.commande_id = :commande_id"
        );

        $stmt->execute([':commande_id' => $commandeId]);
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT c.*, u.username, p.methode,
                    p.statut AS paiement_statut, p.carte_last4, p.reference
             FROM commandes c
             INNER JOIN users u ON u.id = c.user_id
             LEFT JOIN paiements p ON p.commande_id = c.id
             WHERE c.id = :id
             LIMIT 1"
        );

        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function findByIdForUpdate(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT c.*, p.methode, p.statut AS paiement_statut
             FROM commandes c
             LEFT JOIN paiements p ON p.commande_id = c.id
             WHERE c.id = :id
             LIMIT 1
             FOR UPDATE"
        );

        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function findItems(int $commandeId): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM commande_items
             WHERE commande_id = :id
             ORDER BY id"
        );

        $stmt->execute([':id' => $commandeId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT c.*, p.methode, p.statut AS paiement_statut
             FROM commandes c
             LEFT JOIN paiements p ON p.commande_id = c.id
             WHERE c.user_id = :user_id
             ORDER BY c.created_at DESC, c.id DESC"
        );

        $stmt->execute([':user_id' => $userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function search(string $q, string $statut, int $page, int $perPage): array
    {
        $where = [];
        $params = [];

        if ($q !== '') {
            $where[] = '(u.username LIKE :query OR c.id = :order_id)';
            $params[':query'] = '%' . $q . '%';
            $params[':order_id'] = ctype_digit($q) ? (int) $q : 0;
        }

        if ($statut !== '' && in_array($statut, self::STATUTS, true)) {
            $where[] = 'c.statut = :statut';
            $params[':statut'] = $statut;
        }

        $condition = $where ? ' WHERE ' . implode(' AND ', $where) : '';

        $count = $this->db->prepare(
            "SELECT COUNT(*)
             FROM commandes c
             INNER JOIN users u ON u.id = c.user_id
             $condition"
        );

        $count->execute($params);
        $total = (int) $count->fetchColumn();

        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $offset = ($page - 1) * $perPage;

        $stmt = $this->db->prepare(
            "SELECT c.*, u.username, p.methode, p.statut AS paiement_statut
             FROM commandes c
             INNER JOIN users u ON u.id = c.user_id
             LEFT JOIN paiements p ON p.commande_id = c.id
             $condition
             ORDER BY c.created_at DESC, c.id DESC
             LIMIT :limit OFFSET :offset"
        );

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }

        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'rows' => $stmt->fetchAll(PDO::FETCH_ASSOC),
            'total' => $total
        ];
    }

    public function stats(): array
    {
        $row = $this->db->query(
            "SELECT COUNT(*) AS nb,
                    COALESCE(SUM(CASE WHEN p.statut = 'reussi' THEN c.total ELSE 0 END), 0) AS ca,
                    COALESCE(SUM(c.statut = 'en_attente'), 0) AS en_attente
             FROM commandes c
             LEFT JOIN paiements p ON p.commande_id = c.id"
        )->fetch(PDO::FETCH_ASSOC);

        return [
            'nb' => (int) $row['nb'],
            'ca' => (float) $row['ca'],
            'en_attente' => (int) $row['en_attente']
        ];
    }

    public function updateContact(int $id, string $adresse, string $tel): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE commandes
             SET adresse_livraison = :adresse, telephone = :telephone
             WHERE id = :id AND statut IN ('en_attente', 'payee')"
        );

        return $stmt->execute([
            ':adresse' => $adresse,
            ':telephone' => $tel,
            ':id' => $id
        ]);
    }

    public function updateStatut(int $id, string $statut): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE commandes SET statut = :statut WHERE id = :id"
        );

        return $stmt->execute([
            ':statut' => $statut,
            ':id' => $id
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM commandes WHERE id = :id"
        );

        return $stmt->execute([':id' => $id]);
    }
}
