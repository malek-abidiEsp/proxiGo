<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/PointRetrait.php';

class PointRetraitController
{
    public function index(): array
    {
        try {
            return Database::getConnexion()
                ->query("SELECT * FROM point_retrait ORDER BY id DESC")
                ->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function show(int $id): ?array
    {
        try {
            $query = Database::getConnexion()->prepare(
                "SELECT * FROM point_retrait WHERE id = :id"
            );
            $query->execute(['id' => $id]);
            $result = $query->fetch(PDO::FETCH_ASSOC);

            return $result ?: null;
        } catch (PDOException $e) {
            return null;
        }
    }

    public function store(PointRetrait $pointRetrait): bool
    {
        if (
            trim($pointRetrait->getNom()) === '' ||
            trim($pointRetrait->getAdresse()) === '' ||
            trim($pointRetrait->getHoraires()) === ''
        ) {
            return false;
        }

        $sql = "INSERT INTO point_retrait (nom, adresse, horaires)
                VALUES (:nom, :adresse, :horaires)";

        try {
            $query = Database::getConnexion()->prepare($sql);

            return $query->execute([
                'nom' => $pointRetrait->getNom(),
                'adresse' => $pointRetrait->getAdresse(),
                'horaires' => $pointRetrait->getHoraires()
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function update(PointRetrait $pointRetrait, int $id): bool
    {
        if (
            $id <= 0 ||
            trim($pointRetrait->getNom()) === '' ||
            trim($pointRetrait->getAdresse()) === '' ||
            trim($pointRetrait->getHoraires()) === ''
        ) {
            return false;
        }

        $sql = "UPDATE point_retrait
                SET nom = :nom, adresse = :adresse, horaires = :horaires
                WHERE id = :id";

        try {
            $query = Database::getConnexion()->prepare($sql);

            return $query->execute([
                'id' => $id,
                'nom' => $pointRetrait->getNom(),
                'adresse' => $pointRetrait->getAdresse(),
                'horaires' => $pointRetrait->getHoraires()
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function destroy(int $id): bool
    {
        if ($id <= 0) {
            return false;
        }

        try {
            $query = Database::getConnexion()->prepare(
                "DELETE FROM point_retrait WHERE id = :id"
            );

            return $query->execute(['id' => $id]);
        } catch (PDOException $e) {
            return false;
        }
    }
}
