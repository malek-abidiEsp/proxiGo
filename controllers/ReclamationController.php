<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/ReclamationModel.php';
require_once __DIR__ . '/../models/ReponseModel.php';

class ReclamationController
{
    private PDO $pdo;

    private const TYPES = ['service', 'produit', 'livraison', 'autre'];
    private const BANNED_WORDS = ['idiot', 'stupide', 'nul'];
    private const SORT_COLUMNS = [
        'id'            => 'r.id',
        'sujet'         => 'r.sujet',
        'type'          => 'r.type',
        'statut'        => 'r.statut',
        'date_creation' => 'r.date_creation',
    ];

    public function __construct()
    {
        $this->pdo = Database::getConnexion();
    }

    // ---------- Validation côté serveur ----------
    private function validate(array $data): array
    {
        $errors = [];
        $sujet = trim((string) ($data['sujet'] ?? ''));
        $description = trim((string) ($data['description'] ?? ''));
        $type = trim((string) ($data['type'] ?? ''));

        if (mb_strlen($sujet) < 5) {
            $errors['sujet'] = 'Le sujet doit contenir au moins 5 caractères.';
        }

        if (mb_strlen($description) < 20) {
            $errors['description'] = 'La description doit contenir au moins 20 caractères.';
        }

        if (!in_array($type, self::TYPES, true)) {
            $errors['type'] = 'Type invalide.';
        }

        // Règle métier : mots interdits
        foreach (self::BANNED_WORDS as $word) {
            if (stripos($description, $word) !== false) {
                $errors['description'] = 'Votre description contient un mot interdit.';
                break;
            }
        }

        return $errors;
    }

    // ---------- Lecture (jointure reclamation + reponse) ----------
    private function fetchWithReponses(string $where, array $params, string $orderBy): array
    {
        $sql = "SELECT r.*, p.id AS rep_id, p.message AS rep_message, p.date_reponse AS rep_date
                FROM reclamation r
                LEFT JOIN reponse p ON p.id_reclamation = r.id
                $where
                ORDER BY $orderBy, p.date_reponse ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        $list = [];
        foreach ($stmt->fetchAll() as $row) {
            $id = (int) $row['id'];

            if (!isset($list[$id])) {
                $list[$id] = ReclamationModel::fromArray($row);
            }

            if ($row['rep_id'] !== null) {
                $list[$id]->addReponse(ReponseModel::fromArray([
                    'id'             => $row['rep_id'],
                    'id_reclamation' => $id,
                    'message'        => $row['rep_message'],
                    'date_reponse'   => $row['rep_date'],
                ]));
            }
        }

        return array_values($list);
    }

    public function findByUser(int $userId): array
    {
        return $this->fetchWithReponses('WHERE r.id_user = :u', [':u' => $userId], 'r.date_creation DESC');
    }

    public function findAllWithReponses(string $sort = 'date_creation', string $dir = 'DESC'): array
    {
        $column = self::SORT_COLUMNS[$sort] ?? 'r.date_creation';
        $direction = strtoupper($dir) === 'ASC' ? 'ASC' : 'DESC';

        return $this->fetchWithReponses('', [], "$column $direction, r.id DESC");
    }

    public function findById(int $id): ?ReclamationModel
    {
        $stmt = $this->pdo->prepare('SELECT * FROM reclamation WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ? ReclamationModel::fromArray($row) : null;
    }

    private function findReponseById(int $id): ?ReponseModel
    {
        $stmt = $this->pdo->prepare('SELECT * FROM reponse WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ? ReponseModel::fromArray($row) : null;
    }

    // ---------- Front Office ----------
    public function add(int $userId, array $data): array
    {
        $errors = $this->validate($data);
        if (!empty($errors)) {
            return $errors;
        }

        $stmt = $this->pdo->prepare(
            'INSERT INTO reclamation (id_user, sujet, description, type)
             VALUES (:u, :s, :d, :t)'
        );
        $stmt->execute([
            ':u' => $userId,
            ':s' => trim($data['sujet']),
            ':d' => trim($data['description']),
            ':t' => trim($data['type']),
        ]);

        return [];
    }

    public function edit(int $id, int $userId, array $data): array
    {
        $rec = $this->findById($id);

        // Règle métier : modifiable seulement si "en attente" et par son propriétaire
        if (!$rec || $rec->getUserId() !== $userId || $rec->getStatut() !== 'en attente') {
            return ['statut' => 'Cette réclamation ne peut plus être modifiée.'];
        }

        $errors = $this->validate($data);
        if (!empty($errors)) {
            return $errors;
        }

        $stmt = $this->pdo->prepare(
            'UPDATE reclamation SET sujet = :s, description = :d, type = :t WHERE id = :id'
        );
        $stmt->execute([
            ':s'  => trim($data['sujet']),
            ':d'  => trim($data['description']),
            ':t'  => trim($data['type']),
            ':id' => $id,
        ]);

        return [];
    }

    /** $userId = null pour l'admin (pas de contrôle de propriétaire) */
    public function remove(int $id, ?int $userId = null): array
    {
        $rec = $this->findById($id);

        if (!$rec || ($userId !== null && $rec->getUserId() !== $userId)) {
            return ['statut' => 'Réclamation introuvable.'];
        }

        if ($rec->getStatut() === 'traitee') {
            return ['statut' => 'Suppression impossible : réclamation déjà traitée.'];
        }

        $stmt = $this->pdo->prepare('DELETE FROM reclamation WHERE id = :id');
        $stmt->execute([':id' => $id]);

        return [];
    }

    // ---------- Back Office ----------
    private function updateStatut(int $id, string $statut): void
    {
        $stmt = $this->pdo->prepare('UPDATE reclamation SET statut = :s WHERE id = :id');
        $stmt->execute([':s' => $statut, ':id' => $id]);
    }

    public function answer(int $reclamationId, string $message): array
    {
        $message = trim($message);
        if (mb_strlen($message) < 3) {
            return ['message' => 'La réponse doit contenir au moins 3 caractères.'];
        }

        $rec = $this->findById($reclamationId);
        // Règle métier : pas de réponse sur une réclamation déjà traitée
        if (!$rec || $rec->getStatut() === 'traitee') {
            return ['statut' => 'Réclamation déjà traitée.'];
        }

        $stmt = $this->pdo->prepare(
            'INSERT INTO reponse (id_reclamation, message) VALUES (:r, :m)'
        );
        $stmt->execute([':r' => $reclamationId, ':m' => $message]);

        $this->updateStatut($reclamationId, 'en cours');

        return [];
    }

    public function editReponse(int $reponseId, string $message): array
    {
        $message = trim($message);
        if (mb_strlen($message) < 3) {
            return ['message' => 'La réponse doit contenir au moins 3 caractères.'];
        }

        $rep = $this->findReponseById($reponseId);
        if (!$rep) {
            return ['message' => 'Réponse introuvable.'];
        }

        $rec = $this->findById($rep->getReclamationId());
        if (!$rec || $rec->getStatut() === 'traitee') {
            return ['statut' => 'Réclamation déjà traitée.'];
        }

        $stmt = $this->pdo->prepare('UPDATE reponse SET message = :m WHERE id = :id');
        $stmt->execute([':m' => $message, ':id' => $reponseId]);

        return [];
    }

    public function removeReponse(int $reponseId): array
    {
        $rep = $this->findReponseById($reponseId);
        if (!$rep) {
            return ['message' => 'Réponse introuvable.'];
        }

        $reclamationId = $rep->getReclamationId();
        $rec = $this->findById($reclamationId);
        if (!$rec || $rec->getStatut() === 'traitee') {
            return ['statut' => 'Réclamation déjà traitée.'];
        }

        $stmt = $this->pdo->prepare('DELETE FROM reponse WHERE id = :id');
        $stmt->execute([':id' => $reponseId]);

        // Règle métier : plus aucune réponse => retour à "en attente"
        $count = $this->pdo->prepare('SELECT COUNT(*) FROM reponse WHERE id_reclamation = :r');
        $count->execute([':r' => $reclamationId]);

        if ((int) $count->fetchColumn() === 0) {
            $this->updateStatut($reclamationId, 'en attente');
        }

        return [];
    }

    public function close(int $id): bool
    {
        $rec = $this->findById($id);

        if (!$rec) {
            return false;
        }

        $this->updateStatut($id, 'traitee');
        return true;
    }
}