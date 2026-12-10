<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Livreur.php';

class LivreurController
{
    public function index(): array
    {
        $sql = "SELECT l.*, u.username
                FROM livreur l
                LEFT JOIN users u ON l.user_id = u.id
                ORDER BY l.id DESC";

        try {
            return Database::getConnexion()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function show(int $id): ?array
    {
        $sql = "SELECT l.*, u.username
                FROM livreur l
                LEFT JOIN users u ON l.user_id = u.id
                WHERE l.id = :id";

        try {
            $query = Database::getConnexion()->prepare($sql);
            $query->execute(['id' => $id]);
            $result = $query->fetch(PDO::FETCH_ASSOC);

            return $result ?: null;
        } catch (PDOException $e) {
            return null;
        }
    }

    public function add(Livreur $livreur): bool
    {
        if (
            $livreur->getUserId() <= 0 ||
            trim($livreur->getNom()) === '' ||
            !preg_match('/^[0-9]{8}$/', $livreur->getTelephone()) ||
            trim($livreur->getZone()) === ''
        ) {
            return false;
        }

        $db = Database::getConnexion();

        try {
            $checkUser = $db->prepare(
                "SELECT id FROM users WHERE id = :user_id AND role_id = 2"
            );
            $checkUser->execute(['user_id' => $livreur->getUserId()]);

            if (!$checkUser->fetch()) {
                return false;
            }

            $checkLivreur = $db->prepare(
                "SELECT id FROM livreur WHERE user_id = :user_id"
            );
            $checkLivreur->execute(['user_id' => $livreur->getUserId()]);

            if ($checkLivreur->fetch()) {
                return false;
            }

            $sql = "INSERT INTO livreur
                    (user_id, nom, telephone, zone, disponibilite, vehicule, note_moyenne, nb_livraisons)
                    VALUES
                    (:user_id, :nom, :telephone, :zone, :disponibilite, :vehicule, :note_moyenne, :nb_livraisons)";

            $query = $db->prepare($sql);

            return $query->execute([
                'user_id' => $livreur->getUserId(),
                'nom' => $livreur->getNom(),
                'telephone' => $livreur->getTelephone(),
                'zone' => $livreur->getZone(),
                'disponibilite' => $livreur->getDisponibilite(),
                'vehicule' => $livreur->getVehicule(),
                'note_moyenne' => $livreur->getNoteMoyenne(),
                'nb_livraisons' => $livreur->getNbLivraisons()
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function update(Livreur $livreur, int $id): bool
    {
        if (
            $id <= 0 ||
            trim($livreur->getNom()) === '' ||
            !preg_match('/^[0-9]{8}$/', $livreur->getTelephone()) ||
            trim($livreur->getZone()) === ''
        ) {
            return false;
        }

        $sql = "UPDATE livreur
                SET nom = :nom, telephone = :telephone, zone = :zone, vehicule = :vehicule
                WHERE id = :id";

        try {
            $query = Database::getConnexion()->prepare($sql);

            return $query->execute([
                'id' => $id,
                'nom' => $livreur->getNom(),
                'telephone' => $livreur->getTelephone(),
                'zone' => $livreur->getZone(),
                'vehicule' => $livreur->getVehicule()
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function updateDisponibilite(int $id, int $disponibilite): bool
    {
        if ($id <= 0 || !in_array($disponibilite, [0, 1], true)) {
            return false;
        }

        try {
            $query = Database::getConnexion()->prepare(
                "UPDATE livreur SET disponibilite = :disponibilite WHERE id = :id"
            );

            return $query->execute([
                'id' => $id,
                'disponibilite' => $disponibilite
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function delete(int $id): bool
    {
        if ($id <= 0) {
            return false;
        }

        try {
            $query = Database::getConnexion()->prepare(
                "DELETE FROM livreur WHERE id = :id"
            );

            return $query->execute(['id' => $id]);
        } catch (PDOException $e) {
            return false;
        }
    }
}
