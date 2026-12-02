<?php
require_once __DIR__ . '/../config/Database.php';

class Reclamation {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function create(int $idUser, string $sujet, string $description, string $type): bool {
        $sql = "INSERT INTO reclamation (id_user, sujet, description, type)
                VALUES (:u, :s, :d, :t)";
        return $this->db->prepare($sql)->execute([
            ':u' => $idUser, ':s' => $sujet, ':d' => $description, ':t' => $type
        ]);
    }

    public function findById(int $id): ?array {
        $st = $this->db->prepare("SELECT * FROM reclamation WHERE id = :id");
        $st->execute([':id' => $id]);
        return $st->fetch() ?: null;
    }

    public function findByUser(int $idUser): array {
        $st = $this->db->prepare("SELECT * FROM reclamation WHERE id_user = :u ORDER BY date_creation DESC");
        $st->execute([':u' => $idUser]);
        return $st->fetchAll();
    }

    // JOINTURE reclamation + reponse (Back Office)
    public function findAllWithReponse(): array {
        $sql = "SELECT r.*, p.id AS id_reponse, p.message, p.date_reponse
                FROM reclamation r
                LEFT JOIN reponse p ON p.id_reclamation = r.id
                ORDER BY r.date_creation DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function update(int $id, string $sujet, string $description, string $type): bool {
        $sql = "UPDATE reclamation SET sujet=:s, description=:d, type=:t WHERE id=:id";
        return $this->db->prepare($sql)->execute([
            ':s' => $sujet, ':d' => $description, ':t' => $type, ':id' => $id
        ]);
    }

    public function updateStatut(int $id, string $statut): bool {
        return $this->db->prepare("UPDATE reclamation SET statut=:s WHERE id=:id")
                        ->execute([':s' => $statut, ':id' => $id]);
    }

    public function delete(int $id): bool {
        return $this->db->prepare("DELETE FROM reclamation WHERE id=:id")
                        ->execute([':id' => $id]);
    }
}