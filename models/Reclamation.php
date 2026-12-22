<?php
require_once __DIR__ . '/../config/database.php';

class Reclamation {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnexion();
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
    // JOINTURE reclamation + reponse, triée, 1 ligne par réclamation
    public function findAllWithReponse(string $sort = 'date_creation', string $dir = 'DESC'): array {
            // liste blanche: jamais de variable utilisateur directe dans ORDER BY
            $allowed = [
                'id'            => 'r.id',
                'sujet'         => 'r.sujet',
                'type'          => 'r.type',
                'statut'        => 'r.statut',
                'date_creation' => 'r.date_creation',
            ];
            $col = $allowed[$sort] ?? 'r.date_creation';
            $dir = strtoupper($dir) === 'ASC' ? 'ASC' : 'DESC';
    
            $sql = "SELECT r.*, p.id AS id_reponse, p.message, p.date_reponse
                    FROM reclamation r
                    LEFT JOIN reponse p ON p.id_reclamation = r.id
                    ORDER BY $col $dir, r.id DESC, p.date_reponse ASC";
    
            $grouped = [];
            foreach ($this->db->query($sql)->fetchAll() as $row) {
                $id = (int) $row['id'];
    
                if (!isset($grouped[$id])) {
                    $rec = $row;
                    unset($rec['id_reponse'], $rec['message'], $rec['date_reponse']);
                    $rec['reponses'] = [];
                    $grouped[$id] = $rec;
                }
    
                if ($row['id_reponse'] !== null) {
                    $grouped[$id]['reponses'][] = [
                        'id'           => (int) $row['id_reponse'],
                        'message'      => $row['message'],
                        'date_reponse' => $row['date_reponse'],
                    ];
                }
            }
            return array_values($grouped);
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