<?php

require_once __DIR__ . '/../config/database.php';

class Produit
{
        
    public function existsInBoutique(string $nom, int $idBoutique, int $excludeId = 0): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM produit
             WHERE LOWER(nom) = LOWER(:nom) AND id_boutique = :b AND id != :id'
        );
        $stmt->execute(['nom' => trim($nom), 'b' => $idBoutique, 'id' => $excludeId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    // Règle: compter les produits d'une boutique
    public function countByBoutique(int $idBoutique): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM produit WHERE id_boutique = :b');
        $stmt->execute(['b' => $idBoutique]);
        return (int) $stmt->fetchColumn();
    }
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // READ: tous les produits AVEC le nom de la boutique (JOINTURE)
    public function getAll(): array
    {
        $sql = 'SELECT p.*, b.nom AS boutique_nom
                FROM produit p
                JOIN boutique b ON p.id_boutique = b.id
                ORDER BY p.id DESC';
        return $this->db->query($sql)->fetchAll();
    }

    // READ: un produit par id (avec boutique)
    public function getById(int $id): array|false
    {
        $sql = 'SELECT p.*, b.nom AS boutique_nom
                FROM produit p
                JOIN boutique b ON p.id_boutique = b.id
                WHERE p.id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    // READ: produits d'une boutique
    public function getByBoutique(int $idBoutique): array
    {
        $stmt = $this->db->prepare('SELECT * FROM produit WHERE id_boutique = :id ORDER BY id DESC');
        $stmt->execute(['id' => $idBoutique]);
        return $stmt->fetchAll();
    }

    // CREATE
    public function create(array $data): bool
    {
        $sql = 'INSERT INTO produit (nom, description, prix, stock, photo, categorie, id_boutique)
                VALUES (:nom, :description, :prix, :stock, :photo, :categorie, :id_boutique)';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'nom'         => $data['nom'],
            'description' => $data['description'] ?? null,
            'prix'        => $data['prix'],
            'stock'       => $data['stock'],
            'photo'       => $data['photo'] ?? null,
            'categorie'   => $data['categorie'] ?? null,
            'id_boutique' => $data['id_boutique'],
        ]);
    }

    // UPDATE
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE produit
                SET nom = :nom, description = :description, prix = :prix, stock = :stock,
                    photo = :photo, categorie = :categorie, id_boutique = :id_boutique
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id'          => $id,
            'nom'         => $data['nom'],
            'description' => $data['description'] ?? null,
            'prix'        => $data['prix'],
            'stock'       => $data['stock'],
            'photo'       => $data['photo'] ?? null,
            'categorie'   => $data['categorie'] ?? null,
            'id_boutique' => $data['id_boutique'],
        ]);
    }

    // DELETE
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM produit WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}