<?php

require_once __DIR__ . '/../config/database.php';

class Boutique
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // READ: toutes les boutiques
    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT * FROM boutique ORDER BY id DESC');
        return $stmt->fetchAll();
    }

    // READ: une boutique par id
    public function getById(int $id): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM boutique WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    // CREATE
    public function create(array $data): bool
    {
        $sql = 'INSERT INTO boutique (nom, description, adresse, telephone, horaires, logo)
                VALUES (:nom, :description, :adresse, :telephone, :horaires, :logo)';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'nom'         => $data['nom'],
            'description' => $data['description'] ?? null,
            'adresse'     => $data['adresse'],
            'telephone'   => $data['telephone'],
            'horaires'    => $data['horaires'] ?? null,
            'logo'        => $data['logo'] ?? null,
        ]);
    }

    // UPDATE
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE boutique
                SET nom = :nom, description = :description, adresse = :adresse,
                    telephone = :telephone, horaires = :horaires, logo = :logo
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id'          => $id,
            'nom'         => $data['nom'],
            'description' => $data['description'] ?? null,
            'adresse'     => $data['adresse'],
            'telephone'   => $data['telephone'],
            'horaires'    => $data['horaires'] ?? null,
            'logo'        => $data['logo'] ?? null,
        ]);
    }

    // DELETE
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM boutique WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}