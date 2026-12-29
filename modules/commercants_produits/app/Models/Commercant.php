<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Commercant
{
    public const STATUTS = ['en_attente' => 'Pending', 'valide' => 'Approved', 'suspendu' => 'Suspended'];

    private PDO $db;
    public function __construct() { $this->db = Database::get(); }

    /** Liste + nombre de produits (jointure/agrégat), avec recherche et filtre */
    public function all(string $q = '', string $statut = '', string $sort = 'date', string $dir = 'desc'): array
    {
        $sql = "SELECT c.*, COUNT(p.id) AS nb_produits
                FROM commercant c
                LEFT JOIN produit p ON p.id_commercant = c.id
                WHERE 1=1";
        $params = [];
        if ($q !== '') {
            $sql .= " AND (c.nom_boutique LIKE :q OR c.ville LIKE :q OR c.email LIKE :q)";
            $params['q'] = "%$q%";
        }
        if ($statut !== '' && isset(self::STATUTS[$statut])) {
            $sql .= " AND c.statut = :s";
            $params['s'] = $statut;
        }
        $cols = ['nom' => 'c.nom_boutique', 'ville' => 'c.ville', 'statut' => 'c.statut', 'produits' => 'nb_produits', 'date' => 'c.created_at'];
        $col = $cols[$sort] ?? 'c.created_at';
        $dir = strtolower($dir) === 'asc' ? 'ASC' : 'DESC';
        $sql .= " GROUP BY c.id ORDER BY $col $dir, c.id DESC";
        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare("SELECT * FROM commercant WHERE id = ?");
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    /** Commerçants validés (utilisés dans les listes déroulantes et le Front Office) */
    public function valides(): array
    {
        return $this->db->query(
            "SELECT c.*, COUNT(p.id) AS nb_produits
             FROM commercant c
             LEFT JOIN produit p ON p.id_commercant = c.id AND p.actif = 1
             WHERE c.statut = 'valide'
             GROUP BY c.id ORDER BY c.nom_boutique"
        )->fetchAll();
    }

    public function exists(string $field, string $value, ?int $ignoreId = null): bool
    {
        if (!in_array($field, ['nom_boutique', 'email'], true)) return false;
        $st = $this->db->prepare("SELECT COUNT(*) FROM commercant WHERE $field = ? AND id <> ?");
        $st->execute([$value, $ignoreId ?? 0]);
        return (int)$st->fetchColumn() > 0;
    }

    public function create(array $d): int
    {
        $st = $this->db->prepare(
            "INSERT INTO commercant (nom_boutique,email,telephone,ville,adresse,description,statut)
             VALUES (:nom_boutique,:email,:telephone,:ville,:adresse,:description,:statut)"
        );
        $st->execute($this->bind($d));
        return (int)$this->db->lastInsertId();
    }

    /**
     * Règle métier : si le commerçant n'est plus "validé",
     * tous ses produits sont automatiquement désactivés.
     */
    public function update(int $id, array $d): void
    {
        $this->db->beginTransaction();
        try {
            $st = $this->db->prepare(
                "UPDATE commercant SET nom_boutique=:nom_boutique, email=:email, telephone=:telephone,
                 ville=:ville, adresse=:adresse, description=:description, statut=:statut WHERE id=:id"
            );
            $st->execute($this->bind($d) + ['id' => $id]);
            if ($d['statut'] !== 'valide') {
                $this->db->prepare("UPDATE produit SET actif = 0 WHERE id_commercant = ?")->execute([$id]);
            }
            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function setStatut(int $id, string $statut): void
    {
        $c = $this->find($id);
        if ($c) $this->update($id, array_merge($c, ['statut' => $statut]));
    }

    public function countProduits(int $id): int
    {
        $st = $this->db->prepare("SELECT COUNT(*) FROM produit WHERE id_commercant = ?");
        $st->execute([$id]);
        return (int)$st->fetchColumn();
    }

    public function delete(int $id): void
    {
        $this->db->prepare("DELETE FROM commercant WHERE id = ?")->execute([$id]);
    }

    public function stats(): array
    {
        return $this->db->query(
            "SELECT COUNT(*) AS total,
                    SUM(statut='valide') AS valides,
                    SUM(statut='en_attente') AS en_attente,
                    SUM(statut='suspendu') AS suspendus
             FROM commercant"
        )->fetch();
    }

    /** Boutique appartenant à un utilisateur (une boutique par compte) */
    public function findByUser(int $userId): ?array
    {
        $st = $this->db->prepare("SELECT * FROM commercant WHERE user_id = ? LIMIT 1");
        $st->execute([$userId]);
        return $st->fetch() ?: null;
    }

    /** Demande de boutique faite par un utilisateur : toujours "en attente" jusqu'à validation par l'admin */
    public function createForUser(int $userId, array $d): int
    {
        $st = $this->db->prepare(
            "INSERT INTO commercant (user_id,nom_boutique,email,telephone,ville,adresse,description,statut)
             VALUES (:user_id,:nom_boutique,:email,:telephone,:ville,:adresse,:description,'en_attente')"
        );
        $st->execute([
            'user_id' => $userId, 'nom_boutique' => $d['nom_boutique'], 'email' => $d['email'],
            'telephone' => $d['telephone'], 'ville' => $d['ville'], 'adresse' => $d['adresse'],
            'description' => ($d['description'] ?? '') !== '' ? $d['description'] : null,
        ]);
        return (int)$this->db->lastInsertId();
    }

    /** Le commerçant modifie ses informations ; le statut reste géré par l'admin */
    public function updateInfo(int $id, array $d): void
    {
        $st = $this->db->prepare(
            "UPDATE commercant SET nom_boutique=:nom_boutique, email=:email, telephone=:telephone,
             ville=:ville, adresse=:adresse, description=:description WHERE id=:id"
        );
        $st->execute([
            'nom_boutique' => $d['nom_boutique'], 'email' => $d['email'], 'telephone' => $d['telephone'],
            'ville' => $d['ville'], 'adresse' => $d['adresse'],
            'description' => ($d['description'] ?? '') !== '' ? $d['description'] : null, 'id' => $id,
        ]);
    }

    private function bind(array $d): array
    {
        return [
            'nom_boutique' => $d['nom_boutique'], 'email' => $d['email'], 'telephone' => $d['telephone'],
            'ville' => $d['ville'], 'adresse' => $d['adresse'],
            'description' => ($d['description'] ?? '') !== '' ? $d['description'] : null,
            'statut' => $d['statut'],
        ];
    }
}
