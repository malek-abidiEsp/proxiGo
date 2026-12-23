<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Categorie
{
    private PDO $db;
    public function __construct() { $this->db = Database::get(); }

    /** Liste + nombre de produits (LEFT JOIN + COUNT) */
    public function all(): array
    {
        return $this->db->query(
            "SELECT c.*, COUNT(p.id) AS nb_produits
             FROM categorie c
             LEFT JOIN produit p ON p.id_categorie = c.id
             GROUP BY c.id ORDER BY c.nom"
        )->fetchAll();
    }

    /** Liste simple pour les listes déroulantes */
    public function simple(): array
    {
        return $this->db->query("SELECT id, nom FROM categorie ORDER BY nom")->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare("SELECT * FROM categorie WHERE id = ?");
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function exists(string $nom, ?int $ignoreId = null): bool
    {
        $st = $this->db->prepare("SELECT COUNT(*) FROM categorie WHERE nom = ? AND id <> ?");
        $st->execute([$nom, $ignoreId ?? 0]);
        return (int)$st->fetchColumn() > 0;
    }

    public function create(array $d): int
    {
        $st = $this->db->prepare("INSERT INTO categorie (nom, description) VALUES (:nom, :description)");
        $st->execute(['nom' => $d['nom'], 'description' => $d['description'] !== '' ? $d['description'] : null]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $d): void
    {
        $st = $this->db->prepare("UPDATE categorie SET nom = :nom, description = :description WHERE id = :id");
        $st->execute(['nom' => $d['nom'], 'description' => $d['description'] !== '' ? $d['description'] : null, 'id' => $id]);
    }

    public function countProduits(int $id): int
    {
        $st = $this->db->prepare("SELECT COUNT(*) FROM produit WHERE id_categorie = ?");
        $st->execute([$id]);
        return (int)$st->fetchColumn();
    }

    public function delete(int $id): void
    {
        $this->db->prepare("DELETE FROM categorie WHERE id = ?")->execute([$id]);
    }
}
