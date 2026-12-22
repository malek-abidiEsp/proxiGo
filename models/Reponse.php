<?php
require_once __DIR__ . '/../config/Database.php';

class Reponse {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnexion();
    }

    public function create(int $idReclamation, string $message): bool {
        return $this->db->prepare(
            "INSERT INTO reponse (id_reclamation, message) VALUES (:r, :m)"
        )->execute([':r' => $idReclamation, ':m' => $message]);
    }

    public function findByReclamation(int $idReclamation): array {
        $st = $this->db->prepare("SELECT * FROM reponse WHERE id_reclamation=:r ORDER BY date_reponse");
        $st->execute([':r' => $idReclamation]);
        return $st->fetchAll();
    }

    public function update(int $id, string $message): bool {
        return $this->db->prepare("UPDATE reponse SET message=:m WHERE id=:id")
                        ->execute([':m' => $message, ':id' => $id]);
    }

    public function delete(int $id): bool {
        return $this->db->prepare("DELETE FROM reponse WHERE id=:id")
                        ->execute([':id' => $id]);
    }
    public function findById(int $id): ?array {
        $st = $this->db->prepare("SELECT * FROM reponse WHERE id = :id");
        $st->execute([':id' => $id]);
        return $st->fetch() ?: null;
    }
}