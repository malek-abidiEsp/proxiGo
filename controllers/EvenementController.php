
<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Evenement.php';

class EvenementController
{
    private function validateEvenement(Evenement $evenement): array
    {
        $errors = [];

        $titre = trim($evenement->getTitre());
        $lieu = trim($evenement->getLieu());
        $categorie = trim($evenement->getCategorie());

        if (strlen($titre) < 3 || strlen($titre) > 150) {
            $errors[] = 'Le titre doit contenir entre 3 et 150 caractères.';
        }

        if (strlen($lieu) < 2 || strlen($lieu) > 255) {
            $errors[] = 'Le lieu est invalide.';
        }

        if ($categorie === '' || strlen($categorie) > 100) {
            $errors[] = 'La catégorie est obligatoire et ne doit pas dépasser 100 caractères.';
        }

        if ($evenement->getVille() !== null && strlen($evenement->getVille()) > 100) {
            $errors[] = 'La ville ne doit pas dépasser 100 caractères.';
        }

        if ($evenement->getDescription() !== null && strlen($evenement->getDescription()) > 10000) {
            $errors[] = 'La description est trop longue.';
        }

        if ($evenement->getCapaciteMax() <= 0) {
            $errors[] = 'La capacité doit être supérieure à zéro.';
        }

        if (!$this->isValidDate($evenement->getDateDebut()) ||
            !$this->isValidDate($evenement->getDateFin())) {
            $errors[] = 'Les dates sont invalides.';
        } elseif (strtotime($evenement->getDateFin()) <= strtotime($evenement->getDateDebut())) {
            $errors[] = 'La date de fin doit être après la date de début.';
        }

        if ($evenement->getImage() !== null &&
            strlen($evenement->getImage()) > 255) {
            $errors[] = 'Le chemin de l’image est trop long.';
        }

        return $errors;
    }

    private function isValidDate(string $date): bool
    {
        $formats = ['Y-m-d H:i:s', 'Y-m-d\TH:i'];

        foreach ($formats as $format) {
            $parsed = DateTime::createFromFormat($format, $date);

            if ($parsed && $parsed->format($format) === $date) {
                return true;
            }
        }

        return false;
    }

    private function canManageEvenement(int $id, int $userId, string $role): bool
    {
        if ($role === 'admin') {
            return true;
        }

        $db = Database::getConnexion();

        $query = $db->prepare(
            'SELECT id FROM evenement
             WHERE id = :id AND created_by = :created_by'
        );

        $query->execute([
            'id' => $id,
            'created_by' => $userId
        ]);

        return (bool) $query->fetch();
    }

    public function addEvenement(Evenement $evenement, int $userId): bool
    {
        $errors = $this->validateEvenement($evenement);

        if (!empty($errors) || $userId <= 0) {
            return false;
        }

        $sql = "INSERT INTO evenement
                (titre, description, date_debut, date_fin, lieu, ville,
                 categorie, capacite_max, image, statut, created_by, id_commercant)
                VALUES
                (:titre, :description, :date_debut, :date_fin, :lieu, :ville,
                 :categorie, :capacite_max, :image, 'brouillon', :created_by, :id_commercant)";

        $db = Database::getConnexion();

        try {
            $query = $db->prepare($sql);

            return $query->execute([
                'titre' => trim($evenement->getTitre()),
                'description' => $evenement->getDescription(),
                'date_debut' => $evenement->getDateDebut(),
                'date_fin' => $evenement->getDateFin(),
                'lieu' => trim($evenement->getLieu()),
                'ville' => $evenement->getVille(),
                'categorie' => trim($evenement->getCategorie()),
                'capacite_max' => $evenement->getCapaciteMax(),
                'image' => $evenement->getImage(),
                'created_by' => $userId,
                'id_commercant' => $evenement->getIdCommercant()
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function getAllEvenements(): array
    {
        $sql = "SELECT e.*,
                       u.username AS nom_createur,
                       c.nom_boutique,
                       (SELECT COUNT(*)
                        FROM participants p
                        WHERE p.id_evenement = e.id
                          AND p.statut = 'confirmee') AS nombre_participants
                FROM evenement e
                LEFT JOIN users u ON e.created_by = u.id
                LEFT JOIN commercant c ON e.id_commercant = c.id
                ORDER BY e.date_debut DESC";

        $db = Database::getConnexion();

        try {
            $query = $db->query($sql);
            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function getPublishedEvenements(): array
    {
        $sql = "SELECT e.*,
                       u.username AS nom_createur,
                       c.nom_boutique,
                       (SELECT COUNT(*)
                        FROM participants p
                        WHERE p.id_evenement = e.id
                          AND p.statut = 'confirmee') AS nombre_participants
                FROM evenement e
                LEFT JOIN users u ON e.created_by = u.id
                LEFT JOIN commercant c ON e.id_commercant = c.id
                WHERE e.statut = 'publie'
                ORDER BY e.date_debut ASC";

        $db = Database::getConnexion();

        try {
            $query = $db->query($sql);
            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function getEvenementsByUser(int $userId): array
    {
        $sql = "SELECT e.*,
                       u.username AS nom_createur,
                       (SELECT COUNT(*)
                        FROM participants p
                        WHERE p.id_evenement = e.id
                          AND p.statut = 'confirmee') AS nombre_participants
                FROM evenement e
                LEFT JOIN users u ON e.created_by = u.id
                WHERE e.created_by = :created_by
                ORDER BY e.created_at DESC";

        $db = Database::getConnexion();

        try {
            $query = $db->prepare($sql);
            $query->execute(['created_by' => $userId]);
            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function getEvenementById(int $id): ?array
    {
        $sql = "SELECT e.*,
                       u.username AS nom_createur,
                       c.nom_boutique,
                       (SELECT COUNT(*)
                        FROM participants p
                        WHERE p.id_evenement = e.id
                          AND p.statut = 'confirmee') AS nombre_participants
                FROM evenement e
                LEFT JOIN users u ON e.created_by = u.id
                LEFT JOIN commercant c ON e.id_commercant = c.id
                WHERE e.id = :id";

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

    public function updateEvenement(
        Evenement $evenement,
        int $id,
        int $userId,
        string $role
    ): bool {
        if (
            $id <= 0 ||
            $userId <= 0 ||
            !in_array($role, ['admin', 'user'], true) ||
            !empty($this->validateEvenement($evenement)) ||
            !$this->canManageEvenement($id, $userId, $role)
        ) {
            return false;
        }

        $db = Database::getConnexion();

        try {
            if ($role === 'admin') {
                $sql = "UPDATE evenement
                        SET titre = :titre,
                            description = :description,
                            date_debut = :date_debut,
                            date_fin = :date_fin,
                            lieu = :lieu,
                            ville = :ville,
                            categorie = :categorie,
                            capacite_max = :capacite_max,
                            image = :image,
                            statut = :statut,
                            id_commercant = :id_commercant
                        WHERE id = :id";

                $statut = $evenement->getStatut();

                if (!in_array($statut, ['brouillon', 'publie', 'annule', 'termine'], true)) {
                    return false;
                }
            } else {
                $sql = "UPDATE evenement
                        SET titre = :titre,
                            description = :description,
                            date_debut = :date_debut,
                            date_fin = :date_fin,
                            lieu = :lieu,
                            ville = :ville,
                            categorie = :categorie,
                            capacite_max = :capacite_max,
                            image = :image
                        WHERE id = :id";

                $statut = null;
            }

            $query = $db->prepare($sql);

            $params = [
                'id' => $id,
                'titre' => trim($evenement->getTitre()),
                'description' => $evenement->getDescription(),
                'date_debut' => $evenement->getDateDebut(),
                'date_fin' => $evenement->getDateFin(),
                'lieu' => trim($evenement->getLieu()),
                'ville' => $evenement->getVille(),
                'categorie' => trim($evenement->getCategorie()),
                'capacite_max' => $evenement->getCapaciteMax(),
                'image' => $evenement->getImage()
            ];

            if ($role === 'admin') {
                $params['statut'] = $statut;
                $params['id_commercant'] = $evenement->getIdCommercant();
            }

            return $query->execute($params);

        } catch (PDOException $e) {
            return false;
        }
    }

    public function publishEvenement(int $id): bool
    {
        if ($id <= 0) {
            return false;
        }

        $db = Database::getConnexion();

        try {
            $query = $db->prepare(
                "UPDATE evenement
                 SET statut = 'publie'
                 WHERE id = :id AND statut = 'brouillon'"
            );

            return $query->execute(['id' => $id]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function cancelEvenement(int $id): bool
    {
        if ($id <= 0) {
            return false;
        }

        $db = Database::getConnexion();

        try {
            $query = $db->prepare(
                "UPDATE evenement
                 SET statut = 'annule'
                 WHERE id = :id AND statut IN ('brouillon', 'publie')"
            );

            return $query->execute(['id' => $id]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function deleteEvenement(
        int $id,
        int $userId,
        string $role
    ): bool {
        if (
            $id <= 0 ||
            $userId <= 0 ||
            !in_array($role, ['admin', 'user'], true) ||
            !$this->canManageEvenement($id, $userId, $role)
        ) {
            return false;
        }

        $sql = "DELETE FROM evenement WHERE id = :id";

        $db = Database::getConnexion();

        try {
            $query = $db->prepare($sql);
            return $query->execute(['id' => $id]);
        } catch (PDOException $e) {
            return false;
        }
    }
}
