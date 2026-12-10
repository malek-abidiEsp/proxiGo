
<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Participant.php';

class ParticipantController
{
    private function canManageEvent(int $id_evenement, int $userId, string $role): bool
    {
        if ($role === 'admin') {
            return true;
        }

        if ($role !== 'user' || $userId <= 0) {
            return false;
        }

        $db = Database::getConnexion();

        $query = $db->prepare(
            "SELECT id
             FROM evenement
             WHERE id = :id AND created_by = :user_id"
        );

        $query->execute([
            'id' => $id_evenement,
            'user_id' => $userId
        ]);

        return (bool) $query->fetch();
    }

    public function addParticipant(Participant $participant, int $userId): bool
    {
        if ($userId <= 0 || $participant->getIdEvenement() <= 0) {
            return false;
        }

        $db = Database::getConnexion();

        try {
            $db->beginTransaction();

            $eventQuery = $db->prepare(
                "SELECT capacite_max
                 FROM evenement
                 WHERE id = :id AND statut = 'publie'
                 FOR UPDATE"
            );

            $eventQuery->execute([
                'id' => $participant->getIdEvenement()
            ]);

            $event = $eventQuery->fetch(PDO::FETCH_ASSOC);

            if (!$event) {
                $db->rollBack();
                return false;
            }

            $duplicateQuery = $db->prepare(
                "SELECT id, statut
                 FROM participants
                 WHERE id_evenement = :id_evenement
                   AND id_user = :id_user
                 LIMIT 1"
            );

            $duplicateQuery->execute([
                'id_evenement' => $participant->getIdEvenement(),
                'id_user' => $userId
            ]);

            $existing = $duplicateQuery->fetch(PDO::FETCH_ASSOC);

            if ($existing && $existing['statut'] === 'confirmee') {
                $db->rollBack();
                return false;
            }

            $countQuery = $db->prepare(
                "SELECT COUNT(*)
                 FROM participants
                 WHERE id_evenement = :id_evenement
                   AND statut = 'confirmee'"
            );

            $countQuery->execute([
                'id_evenement' => $participant->getIdEvenement()
            ]);

            $count = (int) $countQuery->fetchColumn();

            if ($count >= (int) $event['capacite_max']) {
                $db->rollBack();
                return false;
            }

            if ($existing) {
                $query = $db->prepare(
                    "UPDATE participants
                     SET statut = 'confirmee',
                         presence = 0,
                         date_inscription = CURRENT_TIMESTAMP
                     WHERE id = :id"
                );

                $success = $query->execute([
                    'id' => $existing['id']
                ]);
            } else {
                $query = $db->prepare(
                    "INSERT INTO participants
                     (id_evenement, id_user, statut, presence)
                     VALUES (:id_evenement, :id_user, 'confirmee', 0)"
                );

                $success = $query->execute([
                    'id_evenement' => $participant->getIdEvenement(),
                    'id_user' => $userId
                ]);
            }

            if ($success) {
                $db->commit();
                return true;
            }

            $db->rollBack();
            return false;

        } catch (PDOException $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            return false;
        }
    }

    public function getAllParticipants(): array
    {
        $sql = "SELECT p.*,
                       e.titre AS titre_evenement,
                       e.date_debut,
                       e.date_fin,
                       e.lieu,
                       e.ville,
                       u.username,
                       u.email
                FROM participants p
                INNER JOIN evenement e ON p.id_evenement = e.id
                INNER JOIN users u ON p.id_user = u.id
                ORDER BY p.date_inscription DESC";

        $db = Database::getConnexion();

        try {
            $query = $db->query($sql);
            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function getParticipantById(int $id): ?array
    {
        $sql = "SELECT p.*,
                       e.titre AS titre_evenement,
                       e.date_debut,
                       e.date_fin,
                       e.lieu,
                       e.ville,
                       u.username,
                       u.email
                FROM participants p
                INNER JOIN evenement e ON p.id_evenement = e.id
                INNER JOIN users u ON p.id_user = u.id
                WHERE p.id = :id";

        $db = Database::getConnexion();

        try {
            $query = $db->prepare($sql);
            $query->execute(['id' => $id]);

            $result = $query->fetch(PDO::FETCH_ASSOC);

            return $result ?: null;
        } catch (PDOException $e) {
            return null;
        }
    }

    public function getParticipantsByUser(int $id_user): array
    {
        $sql = "SELECT p.*,
                       e.titre AS titre_evenement,
                       e.description,
                       e.date_debut,
                       e.date_fin,
                       e.lieu,
                       e.ville,
                       e.image,
                       e.statut AS statut_evenement
                FROM participants p
                INNER JOIN evenement e ON p.id_evenement = e.id
                WHERE p.id_user = :id_user
                ORDER BY p.date_inscription DESC";

        $db = Database::getConnexion();

        try {
            $query = $db->prepare($sql);
            $query->execute(['id_user' => $id_user]);

            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function getParticipantsByEvenement(int $id_evenement): array
    {
        $sql = "SELECT p.*,
                       u.username,
                       u.email,
                       e.titre AS titre_evenement
                FROM participants p
                INNER JOIN users u ON p.id_user = u.id
                INNER JOIN evenement e ON p.id_evenement = e.id
                WHERE p.id_evenement = :id_evenement
                ORDER BY p.date_inscription DESC";

        $db = Database::getConnexion();

        try {
            $query = $db->prepare($sql);
            $query->execute(['id_evenement' => $id_evenement]);

            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function updateParticipant(
        Participant $participant,
        int $id,
        int $userId,
        string $role
    ): bool {
        if (
            $id <= 0 ||
            $userId <= 0 ||
            !in_array($participant->getStatut(), ['confirmee', 'annulee'], true) ||
            !in_array($participant->getPresence(), [0, 1], true)
        ) {
            return false;
        }

        $db = Database::getConnexion();

        try {
            $db->beginTransaction();

            $currentQuery = $db->prepare(
                "SELECT p.id, p.id_evenement, p.statut, e.created_by
                 FROM participants p
                 INNER JOIN evenement e ON p.id_evenement = e.id
                 WHERE p.id = :id
                 FOR UPDATE"
            );

            $currentQuery->execute(['id' => $id]);
            $current = $currentQuery->fetch(PDO::FETCH_ASSOC);

            if (!$current) {
                $db->rollBack();
                return false;
            }

            if (
                $role !== 'admin' &&
                (
                    $role !== 'user' ||
                    (int) $current['created_by'] !== $userId
                )
            ) {
                $db->rollBack();
                return false;
            }

            if (
                $participant->getStatut() === 'confirmee' &&
                $current['statut'] !== 'confirmee'
            ) {
                $eventQuery = $db->prepare(
                    "SELECT capacite_max
                     FROM evenement
                     WHERE id = :id
                     FOR UPDATE"
                );

                $eventQuery->execute([
                    'id' => $current['id_evenement']
                ]);

                $event = $eventQuery->fetch(PDO::FETCH_ASSOC);

                if (!$event) {
                    $db->rollBack();
                    return false;
                }

                $countQuery = $db->prepare(
                    "SELECT COUNT(*)
                     FROM participants
                     WHERE id_evenement = :id_evenement
                       AND statut = 'confirmee'"
                );

                $countQuery->execute([
                    'id_evenement' => $current['id_evenement']
                ]);

                if ((int) $countQuery->fetchColumn() >= (int) $event['capacite_max']) {
                    $db->rollBack();
                    return false;
                }
            }

            $query = $db->prepare(
                "UPDATE participants
                 SET statut = :statut,
                     presence = :presence
                 WHERE id = :id"
            );

            $success = $query->execute([
                'id' => $id,
                'statut' => $participant->getStatut(),
                'presence' => $participant->getPresence()
            ]);

            if ($success) {
                $db->commit();
                return true;
            }

            $db->rollBack();
            return false;

        } catch (PDOException $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            return false;
        }
    }

    public function deleteParticipant(
        int $id,
        int $userId,
        string $role
    ): bool {
        if ($id <= 0 || $userId <= 0) {
            return false;
        }

        $db = Database::getConnexion();

        try {
            $query = $db->prepare(
                "SELECT p.id_evenement, e.created_by
                 FROM participants p
                 INNER JOIN evenement e ON p.id_evenement = e.id
                 WHERE p.id = :id"
            );

            $query->execute(['id' => $id]);
            $participant = $query->fetch(PDO::FETCH_ASSOC);

            if (!$participant) {
                return false;
            }

            if (
                $role !== 'admin' &&
                (
                    $role !== 'user' ||
                    (int) $participant['created_by'] !== $userId
                )
            ) {
                return false;
            }

            $deleteQuery = $db->prepare(
                "DELETE FROM participants WHERE id = :id"
            );

            return $deleteQuery->execute(['id' => $id]);

        } catch (PDOException $e) {
            return false;
        }
    }

    public function cancelRegistration(int $id, int $userId): bool
    {
        if ($id <= 0 || $userId <= 0) {
            return false;
        }

        $sql = "UPDATE participants
                SET statut = 'annulee',
                    presence = 0
                WHERE id = :id
                  AND id_user = :id_user
                  AND statut = 'confirmee'";

        $db = Database::getConnexion();

        try {
            $query = $db->prepare($sql);

            return $query->execute([
                'id' => $id,
                'id_user' => $userId
            ]);
                } catch (PDOException $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            error_log('Participant registration error: ' . $e->getMessage());
            throw $e;
        }
    }
}
